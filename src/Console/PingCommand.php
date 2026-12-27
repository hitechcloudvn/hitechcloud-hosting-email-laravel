<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\HostingEmail\Console;

use Illuminate\Console\Command;
use HiTechCloud\HostingEmail\HostingEmailClient;
use HiTechCloud\HostingEmail\Exception\ApiError;

/** Checks connectivity and credentials by calling certificate (GET /certificate). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:hosting-email:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Hosting & Email';

    public function handle(HostingEmailClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->sslCertificates->certificate();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /certificate');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
