<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\HostingEmail\Tests;

use HiTechCloud\Laravel\HostingEmail\Console\EndpointsCommand;
use HiTechCloud\Laravel\HostingEmail\Facades\HostingEmail;
use HiTechCloud\HostingEmail\HostingEmailClient;
use HiTechCloud\HostingEmail\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(HostingEmailClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-hosting-email'));
        self::assertSame($client, HostingEmail::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        HostingEmail::client()->sslCertificates->certificate();
        self::assertSame('/v1/certificate', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        HostingEmail::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(42, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:hosting-email:endpoints')
            ->expectsOutputToContain('/certificate')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:hosting-email:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:hosting-email:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/hosting-email-laravel')->assertExitCode(0);
    }
}
