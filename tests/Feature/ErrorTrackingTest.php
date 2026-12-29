<?php

namespace Tests\Feature;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use RuntimeException;
use Sentry\Breadcrumb;
use Sentry\ClientBuilder;
use Sentry\Event;
use Sentry\EventType;
use Sentry\Laravel\Http\SetRequestIpMiddleware;
use Sentry\Laravel\Http\SetRequestMiddleware;
use Sentry\Laravel\Integration;
use Sentry\Options;
use Sentry\SentrySdk;
use Sentry\Serializer\PayloadSerializer;
use Sentry\State\HubInterface;
use Sentry\Tracing\TransactionContext;
use Sentry\Transport\Result;
use Sentry\Transport\ResultStatus;
use Sentry\Transport\TransportInterface;
use Tests\TestCase;

class ErrorTrackingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // 這裡會故意回報例外，不寫進本機的 log 檔
        config(['logging.default' => 'null']);
    }

    public function test_nothing_is_sent_when_no_dsn_is_configured(): void
    {
        $hub = $this->app->make(HubInterface::class);
        $transport = $this->app->make(ClientBuilder::class)->getTransport();

        $this->assertEmpty(config('sentry.dsn'));
        $this->assertNull($hub->getClient()->getOptions()->getDsn());
        $this->assertFalse($this->app->make(Kernel::class)->hasMiddleware(SetRequestMiddleware::class));
        $this->assertEquals(ResultStatus::skipped(), $transport->send(Event::createEvent())->getStatus());
    }

    public function test_reporting_an_exception_without_a_dsn_does_not_throw(): void
    {
        report(new RuntimeException('boom'));

        $this->addToAssertionCount(1);
    }

    public function test_reporting_gives_up_quickly_when_the_service_is_unreachable(): void
    {
        $options = $this->app->make(HubInterface::class)->getClient()->getOptions();

        $this->assertEquals(1, $options->getHttpConnectTimeout());
        $this->assertEquals(2, $options->getHttpTimeout());
    }

    public function test_cookies_ip_body_and_credentials_are_not_sent(): void
    {
        $transport = $this->fakeTransport();
        $this->enableSentryWithDsn($transport);
        Route::post('/__test/boom', fn () => throw new RuntimeException('boom'));

        $this->call(
            'POST',
            '/__test/boom?q=shirt',
            ['note' => 'secret note'],
            ['laravel_session' => 'session-value'],
            [],
            [
                'REMOTE_ADDR' => '203.0.113.9',
                'HTTP_AUTHORIZATION' => 'Bearer abc',
                'HTTP_X_FORWARDED_FOR' => '198.51.100.7',
                'HTTP_USER_AGENT' => 'TestAgent',
                'HTTP_REFERER' => 'https://example.test/list?q=referer-word',
            ],
        )->assertStatus(500);

        $this->assertCount(1, $transport->events);
        $event = $transport->events[0];
        $request = $event->getRequest();
        $sent = json_encode([$request, $event->getUser()?->getIpAddress()]);

        $this->assertStringEndsWith('/__test/boom', $request['url']);
        $this->assertArrayNotHasKey('query_string', $request);
        $this->assertSame(['https://example.test/list'], $request['headers']['referer']);
        $this->assertArrayNotHasKey('cookies', $request);
        $this->assertArrayNotHasKey('data', $request);
        $this->assertArrayNotHasKey('env', $request);
        $this->assertNull($event->getUser()?->getIpAddress());
        $this->assertSame(['TestAgent'], $request['headers']['user-agent']);
        $this->assertSame(['[Filtered]'], $request['headers']['authorization']);
        $this->assertSame(['[Filtered]'], $request['headers']['x-forwarded-for']);

        foreach (['session-value', 'Bearer abc', '203.0.113.9', '198.51.100.7', 'secret note', 'shirt', 'referer-word'] as $value) {
            $this->assertStringNotContainsString($value, $sent);
        }
    }

    /**
     * 沒設定憑證網址時也要生效。值用亂數產生，才不會從堆疊附帶的原始碼片段裡誤判。
     */
    public function test_database_errors_are_sent_with_placeholders_instead_of_values(): void
    {
        $transport = $this->fakeTransport();
        $this->enableSentryWithDsn($transport);
        $duplicate = Str::random(16);
        $searched = Str::random(16);

        DB::statement('CREATE TEMPORARY TABLE error_tracking_probe (name VARCHAR(32) PRIMARY KEY)');
        DB::table('error_tracking_probe')->insert(['name' => $duplicate]);

        $queries = [
            fn () => DB::table('error_tracking_probe')->insert(['name' => $duplicate]),
            fn () => DB::select('select * from error_tracking_missing where name = ?', [$searched]),
        ];

        foreach ($queries as $query) {
            try {
                $query();
            } catch (QueryException $e) {
                report($e);
            }
        }

        $this->assertCount(2, $transport->events);
        [$duplicateError, $missingTableError] = $transport->events;

        $this->assertSame(
            ['SQLSTATE[23000] (1062), SQL: insert into `error_tracking_probe` (`name`) values (?)', 'SQLSTATE[23000] (1062)'],
            array_map(fn ($exception) => $exception->getValue(), $duplicateError->getExceptions()),
        );
        $this->assertStringContainsString('where name = ?', $missingTableError->getExceptions()[0]->getValue());

        $payload = $this->serialize($duplicateError).$this->serialize($missingTableError);
        $this->assertStringNotContainsString($duplicate, $payload);
        $this->assertStringNotContainsString($searched, $payload);
    }

    public function test_urls_that_act_as_credentials_are_not_sent(): void
    {
        $webhook = 'https://hooks.example.test/webhooks/123/webhook-token';
        $heartbeat = 'https://ping.example.test/heartbeat-token';
        config([
            'app.discord_webhook_url' => $webhook,
            'app.schedule_heartbeat.start_url' => $heartbeat,
        ]);
        $transport = $this->fakeTransport();
        $this->enableSentryWithDsn($transport);

        $post = function (string $url): void {
            throw new RuntimeException("Connection failed for {$url}");
        };

        try {
            $post($webhook);
        } catch (RuntimeException $e) {
            Integration::addBreadcrumb(new Breadcrumb(
                Breadcrumb::LEVEL_ERROR,
                Breadcrumb::TYPE_DEFAULT,
                'log.error',
                "Ping failed for {$heartbeat}",
                ['exception' => new RuntimeException("Timed out for {$heartbeat}")],
            ));
            report($e);
        }

        $this->assertCount(1, $transport->events);
        $payload = $this->serialize($transport->events[0]);

        $this->assertStringContainsString('Connection failed for [Filtered]', $payload);
        $this->assertStringNotContainsString('webhook-token', $payload);
        $this->assertStringNotContainsString('heartbeat-token', $payload);
    }

    public function test_performance_events_go_through_the_same_scrubbing(): void
    {
        $heartbeat = 'https://ping.example.test/heartbeat-token';
        config([
            'app.schedule_heartbeat.start_url' => $heartbeat,
            'sentry.traces_sample_rate' => 1.0,
        ]);
        $transport = $this->fakeTransport();
        $this->enableSentryWithDsn($transport);

        Integration::addBreadcrumb(new Breadcrumb(
            Breadcrumb::LEVEL_INFO,
            Breadcrumb::TYPE_DEFAULT,
            'log.info',
            "Pinged {$heartbeat}",
        ));
        SentrySdk::getCurrentHub()->startTransaction(TransactionContext::make()->setName('probe')->setOp('test'))->finish();

        $this->assertCount(1, $transport->events);
        $this->assertEquals(EventType::transaction(), $transport->events[0]->getType());
        $this->assertStringNotContainsString('heartbeat-token', $this->serialize($transport->events[0]));
    }

    /**
     * 開機時沒有 DSN，這裡補上 DSN 與假的傳送端重建 hub，並掛上有 DSN 時套件會掛的請求 middleware；
     * 事件只會留在記憶體。
     */
    private function enableSentryWithDsn(TransportInterface $transport): void
    {
        config([
            'sentry.dsn' => 'https://public@sentry.example.test/1',
            'sentry.transport' => $transport,
        ]);

        $this->app->forgetInstance(HubInterface::class);
        $this->app->make(HubInterface::class);

        $kernel = $this->app->make(Kernel::class);
        $kernel->pushMiddleware(SetRequestMiddleware::class);
        $kernel->pushMiddleware(SetRequestIpMiddleware::class);
    }

    private function serialize(Event $event): string
    {
        return (new PayloadSerializer(new Options))->serialize($event);
    }

    private function fakeTransport(): TransportInterface
    {
        return new class implements TransportInterface
        {
            /** @var array<int, Event> */
            public array $events = [];

            public function send(Event $event): Result
            {
                $this->events[] = $event;

                return new Result(ResultStatus::success(), $event);
            }

            public function close(?int $timeout = null): Result
            {
                return new Result(ResultStatus::success());
            }
        };
    }
}
