<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\HostingEmail;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\HostingEmail\HostingEmailClient;
use HiTechCloud\HostingEmail\HttpSender;

/** Registers the HiTechCloud Hosting & Email client, facade alias, commands. */
final class HostingEmailServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-hosting-email';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-hosting-email.php';
    }

    protected function clientClass(): string
    {
        return HostingEmailClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/hosting-email-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new HostingEmailClient($options);
    }
}
