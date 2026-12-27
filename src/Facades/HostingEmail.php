<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\HostingEmail\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\HostingEmail\HostingEmailClient.
 *
 * @property-read \HiTechCloud\HostingEmail\Resources\SslCertificatesResource $sslCertificates
 * @property-read \HiTechCloud\HostingEmail\Resources\ServicesResource $services
 * @property-read \HiTechCloud\HostingEmail\Resources\HostingServicesResource $hostingServices
 * @property-read \HiTechCloud\HostingEmail\Resources\DaouSignSslResource $daouSignSsl
 * @property-read \HiTechCloud\HostingEmail\Resources\WebNicSslResource $webNicSsl
 * @property-read \HiTechCloud\HostingEmail\Resources\WebNicSslV3Resource $webNicSslV3
 * @property-read \HiTechCloud\HostingEmail\Resources\DaouSignSslV2Resource $daouSignSslV2
 * @property-read \HiTechCloud\HostingEmail\Resources\HiTechCloudPmgResource $hiTechCloudPmg
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\HostingEmail\HostingEmailClient
 */
final class HostingEmail extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-hosting-email';
    }

    /** The underlying client, for resource access: HostingEmail::client()->sslCertificates->... */
    public static function client(): \HiTechCloud\HostingEmail\HostingEmailClient
    {
        /** @var \HiTechCloud\HostingEmail\HostingEmailClient */
        return static::getFacadeRoot();
    }
}
