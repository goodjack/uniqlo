<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use PDOException;
use Sentry\Breadcrumb as SentryBreadcrumb;
use Sentry\Event;
use Sentry\EventHint;
use Throwable;

/**
 * 送到錯誤追蹤前遮掉這些東西：
 * - 資料庫錯誤的訊息會帶著查詢參數與資料值，只留帶 ? 的 SQL 與錯誤代碼。
 * - 例外自帶的附加資料（例如畫面出錯時附上的畫面變數）可能含使用者輸入，整段不送。
 * - 有些設定的網址本身就是憑證（拿到就能發通知、回報排程狀態），連線失敗時會出現在
 *   例外訊息與 log 裡，換成 [Filtered]。
 */
final class SentryEventScrubber
{
    private const FILTERED = '[Filtered]';

    public static function beforeSend(Event $event, ?EventHint $hint = null): Event
    {
        self::replaceDatabaseMessages($event, $hint?->exception);

        $event->setExtra(array_diff_key($event->getExtra(), ['exception_context' => true]));

        $secrets = self::secrets();

        if ($secrets === []) {
            return $event;
        }

        foreach ($event->getExceptions() as $exception) {
            $exception->setValue(self::scrub($exception->getValue(), $secrets));
        }

        $event->setBreadcrumb(array_map(
            fn (SentryBreadcrumb $breadcrumb) => self::scrubBreadcrumb($breadcrumb, $secrets),
            $event->getBreadcrumbs(),
        ));

        return $event;
    }

    /**
     * 外層例外（例如畫面裡查詢出錯時的 ViewException）的訊息也會整段帶著原始訊息，
     * 所以替換每一層例外裡出現的原始訊息，不只資料庫那幾層。
     */
    private static function replaceDatabaseMessages(Event $event, ?Throwable $exception): void
    {
        $replacements = [];

        for (; $exception !== null; $exception = $exception->getPrevious()) {
            $message = self::databaseMessage($exception);

            if ($message !== null && $exception->getMessage() !== '') {
                $replacements[$exception->getMessage()] = $message;
            }
        }

        if ($replacements === []) {
            return;
        }

        foreach ($event->getExceptions() as $sent) {
            // strtr 先比對最長的字串，含著內層訊息的外層訊息會整段換掉
            $sent->setValue(strtr($sent->getValue(), $replacements));
        }
    }

    private static function databaseMessage(Throwable $exception): ?string
    {
        if (! $exception instanceof PDOException) {
            return null;
        }

        [$state, $driverCode] = ($exception->errorInfo ?? []) + [$exception->getCode(), null];
        $message = "SQLSTATE[{$state}]".($driverCode === null ? '' : " ({$driverCode})");

        return $exception instanceof QueryException ? "{$message}, SQL: {$exception->getSql()}" : $message;
    }

    /**
     * @return array<int, string>
     */
    private static function secrets(): array
    {
        return array_values(array_filter([
            config('app.discord_webhook_url'),
            config('app.schedule_heartbeat.start_url'),
            config('app.schedule_heartbeat.finish_url'),
        ], fn ($value) => is_string($value) && $value !== ''));
    }

    /**
     * @param  array<int, string>  $secrets
     */
    private static function scrubBreadcrumb(SentryBreadcrumb $breadcrumb, array $secrets): SentryBreadcrumb
    {
        if ($breadcrumb->getMessage() !== null) {
            $breadcrumb = $breadcrumb->withMessage(self::scrub($breadcrumb->getMessage(), $secrets));
        }

        foreach ($breadcrumb->getMetadata() as $name => $value) {
            $breadcrumb = $breadcrumb->withMetadata($name, self::scrubValue($value, $secrets));
        }

        return $breadcrumb;
    }

    /**
     * @param  array<int, string>  $secrets
     */
    private static function scrubValue(mixed $value, array $secrets): mixed
    {
        return match (true) {
            is_string($value) => self::scrub($value, $secrets),
            is_array($value) => array_map(fn ($item) => self::scrubValue($item, $secrets), $value),
            $value instanceof Throwable => $value::class.': '.(self::databaseMessage($value) ?? self::scrub($value->getMessage(), $secrets)),
            default => $value,
        };
    }

    /**
     * @param  array<int, string>  $secrets
     */
    private static function scrub(string $text, array $secrets): string
    {
        return str_replace($secrets, self::FILTERED, $text);
    }
}
