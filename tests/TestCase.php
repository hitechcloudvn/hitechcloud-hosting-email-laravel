<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\HostingEmail\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\HostingEmail\Facades\HostingEmail;
use HiTechCloud\Laravel\HostingEmail\HostingEmailServiceProvider;
use HiTechCloud\HostingEmail\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\HostingEmail\HostingEmailClient::class);
        HostingEmail::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, HostingEmailServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudHostingEmail' => HostingEmail::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-hosting-email.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-hosting-email.key', 'test_key');
    }
}
