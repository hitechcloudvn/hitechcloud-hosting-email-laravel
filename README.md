<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Hosting & Email for Laravel: Certificates, mail domains and hosting status inside a Laravel admin area"></p>

# HiTechCloud Hosting & Email for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Hosting & Email. It registers the PHP client `hitechcloud/hosting-email-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus a my.hitechcloud.vn token.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-hosting-email-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-hosting-email-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What you get after composer require: Order SSL; CSR and validation; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-hosting-email-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-hosting-email-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/hosting-email-laravel)](https://packagist.org/packages/hitechcloud/hosting-email-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/hosting-email-sdk`](https://github.com/hitechcloudvn/hitechcloud-hosting-email-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/hosting-email-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/hosting-email-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-hosting-email-config
```

The service provider and the `HiTechCloudHostingEmail` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Set `HITECHCLOUD_API_URL=ote` to use the OTE sandbox: reads return your real data, writes are simulated.

Other keys in `config/hitechcloud-hosting-email.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\HostingEmail\HostingEmailClient;
use HiTechCloud\Laravel\HostingEmail\Facades\HostingEmail;

$result = HostingEmail::client()->sslCertificates->certificate();

// or inject the client
public function show(HostingEmailClient $client) { return $client->sslCertificates->certificate(); }
```

Errors are `HiTechCloud\HostingEmail\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `sslCertificates` | 6 | List SSL Certificates; Certificate details; Download certificate; List available certificates |
| `services` | 9 | List services; Service details; List service methods; Cancel Service |
| `hostingServices` | 5 | Reinstall details; Reinstall Server; Server Power status; Reset Server |
| `daouSignSsl` | 3 | Certificate Status; Supported DCV Methods; Download Certificate |
| `webNicSsl` | 9 | Certificate Status; Supported DCV Methods; Download Certificate; Validation Details |
| `webNicSslV3` | 3 | Certificate Status; Supported DCV Methods; Download Certificate |
| `daouSignSslV2` | 3 | Certificate Status; Supported DCV Methods; Download Certificate |
| `hiTechCloudPmg` | 4 | Mail filtering configuration; Add a domain; Set target mail server; Mail statistics |

Each group is a property of the client, for example `HostingEmail::client()->sslCertificates`. `php artisan hitechcloud:hosting-email:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-hosting-email-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:hosting-email:ping        # check configuration and connectivity
php artisan hitechcloud:hosting-email:endpoints   # list the 42 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\HostingEmail\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
