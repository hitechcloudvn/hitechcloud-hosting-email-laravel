<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Hosting & Email for Laravel"></p>

# HiTechCloud Hosting & Email for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Certificates, mail domains and hosting status inside a Laravel admin area.

Download: [PowerPoint](hitechcloud-hosting-email-laravel-en.pptx) · [PDF](hitechcloud-hosting-email-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| Client websites are tracked in a spreadsheet | A scheduled command reads certificate and hosting status into your database |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="Order SSL; CSR and validation; Client from the container; One config file; Typed exceptions; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/hosting-email-laravel | This package: provider, facade, config file and commands |
| hitechcloud/hosting-email-sdk | PHP client with 42 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-hosting-email.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/hosting-email-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-hosting-email-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:hosting-email:ping
php artisan hitechcloud:hosting-email:endpoints
```

## Limits to plan for

- **Reinstall wipes the hosting.** Reinstall and reset affect the live service: back up first
- **Certificates are paid orders.** Practise the order call on OTE before production
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-hosting-email-laravel-en.pdf)
