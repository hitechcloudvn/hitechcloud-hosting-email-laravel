# HiTechCloud Hosting & Email for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Hosting & Email PHP SDK](https://github.com/hitechcloudvn/hitechcloud-hosting-email-sdk) (`hitechcloud/hosting-email-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-hosting-email-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-hosting-email-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\HostingEmail\HostingEmailClient;
use HiTechCloud\Laravel\HostingEmail\Facades\HostingEmail;

$result = HostingEmail::client()->sslCertificates->certificate();

// or inject the client
public function show(HostingEmailClient $client) { return $client->sslCertificates->certificate(); }
```

Errors are `HiTechCloud\HostingEmail\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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
