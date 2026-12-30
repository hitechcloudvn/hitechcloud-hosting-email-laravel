<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Hosting & Email cho Laravel: Chứng chỉ, tên miền thư và trạng thái hosting trong trang quản trị Laravel"></p>

# HiTechCloud Hosting & Email cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Hosting & Email. Gói đăng ký client PHP `hitechcloud/hosting-email-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng token my.hitechcloud.vn.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-hosting-email-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-hosting-email-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Có gì sau lệnh composer require: Đặt mua SSL; CSR và xác minh; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-hosting-email-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-hosting-email-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/hosting-email-laravel)](https://packagist.org/packages/hitechcloud/hosting-email-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/hosting-email-sdk`](https://github.com/hitechcloudvn/hitechcloud-hosting-email-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/hosting-email-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/hosting-email-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-hosting-email-config
```

Service provider và facade `HiTechCloudHostingEmail` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_API_URL` | Địa chỉ API (mặc định `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | Khoá API |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Đặt `HITECHCLOUD_API_URL=ote` để dùng sandbox OTE: đọc trả dữ liệu thật của bạn, ghi chỉ là mô phỏng.

Các mục khác trong `config/hitechcloud-hosting-email.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\HostingEmail\HostingEmailClient;
use HiTechCloud\Laravel\HostingEmail\Facades\HostingEmail;

$result = HostingEmail::client()->sslCertificates->certificate();

// hoặc inject client
public function show(HostingEmailClient $client) { return $client->sslCertificates->certificate(); }
```

Lỗi là lớp con của `HiTechCloud\HostingEmail\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `sslCertificates` | 6 | Liệt kê chứng chỉ SSL; Chi tiết chứng chỉ; Tải chứng chỉ; Liệt kê chứng chỉ đang bán |
| `services` | 9 | Liệt kê dịch vụ; Chi tiết dịch vụ; Liệt kê thao tác mà dịch vụ hỗ trợ; Huỷ dịch vụ |
| `hostingServices` | 5 | Thông tin cài lại; Cài lại máy chủ; Trạng thái nguồn; Reset máy chủ |
| `daouSignSsl` | 3 | Trạng thái chứng chỉ; Các cách xác minh DCV được hỗ trợ; Tải chứng chỉ |
| `webNicSsl` | 9 | Trạng thái chứng chỉ; Các cách xác minh DCV được hỗ trợ; Tải chứng chỉ; Chi tiết xác minh |
| `webNicSslV3` | 3 | Trạng thái chứng chỉ; Các cách xác minh DCV được hỗ trợ; Tải chứng chỉ |
| `daouSignSslV2` | 3 | Trạng thái chứng chỉ; Các cách xác minh DCV được hỗ trợ; Tải chứng chỉ |
| `hiTechCloudPmg` | 4 | Cấu hình lọc thư; Thêm tên miền; Đặt máy chủ thư đích; Thống kê thư |

Mỗi nhóm là một thuộc tính của client, ví dụ `HostingEmail::client()->sslCertificates`. `php artisan hitechcloud:hosting-email:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-hosting-email-sdk/blob/main/README.vi.md).

## Lệnh Artisan

```bash
php artisan hitechcloud:hosting-email:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:hosting-email:endpoints   # liệt kê 42 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\HostingEmail\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
