<?php

namespace Tests\Feature;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Sentry\Breadcrumb;
use Sentry\ClientBuilder;
use Sentry\Event;
use Sentry\Laravel\Http\SetRequestIpMiddleware;
use Sentry\Laravel\Http\SetRequestMiddleware;
use Sentry\Laravel\Integration;
use Sentry\Options;
use Sentry\Serializer\PayloadSerializer;
use Sentry\State\HubInterface;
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
            ],
        )->assertStatus(500);

        $this->assertCount(1, $transport->events);
        $event = $transport->events[0];
        $request = $event->getRequest();
        $sent = json_encode([$request, $event->getUser()?->getIpAddress()]);

        $this->assertStringContainsString('/__test/boom', $request['url']);
        $this->assertArrayNotHasKey('cookies', $request);
        $this->assertArrayNotHasKey('data', $request);
        $this->assertArrayNotHasKey('env', $request);
        $this->assertNull($event->getUser()?->getIpAddress());
        $this->assertSame(['TestAgent'], $request['headers']['user-agent']);
        $this->assertSame(['[Filtered]'], $request['headers']['authorization']);
        $this->assertSame(['[Filtered]'], $request['headers']['x-forwarded-for']);

        foreach (['session-value', 'Bearer abc', '203.0.113.9', '198.51.100.7', 'secret note'] as $value) {
            $this->assertStringNotContainsString($value, $sent);
        }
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
        $payload = (new PayloadSerializer(new Options))->serialize($transport->events[0]);

        $this->assertStringContainsString('Connection failed for [Filtered]', $payload);
        $this->assertStringNotContainsString('webhook-token', $payload);
        $this->assertStringNotContainsString('heartbeat-token', $payload);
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
