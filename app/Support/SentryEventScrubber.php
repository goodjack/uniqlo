<?php

namespace App\Support;

use Sentry\Breadcrumb as SentryBreadcrumb;
use Sentry\Event;
use Sentry\EventHint;
use Throwable;

/**
 * 有些設定的網址本身就是憑證（拿到就能發通知、回報排程狀態）。連線失敗時這些網址會出現在
 * 例外訊息與 log 裡，送到錯誤追蹤前換成 [Filtered]。
 */
final class SentryEventScrubber
{
    private const FILTERED = '[Filtered]';

    public static function beforeSend(Event $event, ?EventHint $hint = null): Event
    {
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
            $value instanceof Throwable => $value::class.': '.self::scrub($value->getMessage(), $secrets),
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
