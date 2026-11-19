<?php

namespace Daworks\NcloudCloudOutboundMailer\Tests;

use Daworks\NcloudCloudOutboundMailer\NcloudCloudOutboundMailerServiceProvider;
use Daworks\NcloudCloudOutboundMailer\NcloudMailerDriver;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Orchestra\Testbench\TestCase;

/**
 * 라라벨 앱에서 'ncloud' 트랜스포트가 등록되고, Mail 파사드로 보낸 메일이
 * ncloud 발송 API 요청으로 이어지는지 확인한다. 실제 API 는 호출하지 않는다.
 */
class ServiceProviderTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [NcloudCloudOutboundMailerServiceProvider::class];
    }

    /**
     * 프로바이더는 부팅 시점에 설정이 있어야 트랜스포트를 등록하므로 부팅 전에 넣는다.
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('ncloud-cloud-outbound-mailer.auth_key', 'test-key');
        $app['config']->set('ncloud-cloud-outbound-mailer.service_secret', 'test-secret');
        $app['config']->set('ncloud-cloud-outbound-mailer.timeout', '15');
        $app['config']->set('mail.default', 'ncloud');
        $app['config']->set('mail.mailers.ncloud', ['transport' => 'ncloud']);
        $app['config']->set('mail.from', ['address' => 'sender@example.com', 'name' => '보내는 이']);
    }

    public function testRegistersNcloudTransport(): void
    {
        $this->assertInstanceOf(NcloudMailerDriver::class, Mail::mailer('ncloud')->getSymfonyTransport());
    }

    public function testSendsMailThroughLaravelMailer(): void
    {
        $history = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(201, [], json_encode(['requestId' => 'req-42', 'count' => 1])),
        ]));
        $stack->push(Middleware::history($history));

        $transport = Mail::mailer('ncloud')->getSymfonyTransport();
        $client = new \ReflectionProperty($transport, 'client');
        $client->setValue($transport, new Client(['handler' => $stack]));

        $sent = Mail::raw('본문입니다', function (Message $message) {
            $message->to('recipient@example.com', '받는 이')->subject('제목');
        });

        $this->assertSame('req-42', $sent->getMessageId());
        $this->assertCount(1, $history);

        $payload = json_decode((string) $history[0]['request']->getBody(), true);
        $this->assertSame('sender@example.com', $payload['senderAddress']);
        $this->assertSame('제목', $payload['title']);
        $this->assertSame('본문입니다', $payload['body']);
        $this->assertSame([['address' => 'recipient@example.com', 'name' => '받는 이', 'type' => 'R']], $payload['recipients']);
    }
}
