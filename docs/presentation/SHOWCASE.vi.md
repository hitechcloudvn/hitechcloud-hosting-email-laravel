<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Hosting & Email cho Laravel"></p>

# Showcase: HiTechCloud Hosting & Email cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Chứng chỉ, tên miền thư và trạng thái hosting trong trang quản trị Laravel.

Tải về: [PowerPoint](hitechcloud-hosting-email-laravel-vi.pptx) · [PDF](hitechcloud-hosting-email-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| Website của khách được theo dõi trên bảng tính | Lệnh theo lịch đọc trạng thái chứng chỉ và hosting vào cơ sở dữ liệu |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="Đặt mua SSL; CSR và xác minh; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/hosting-email-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/hosting-email-sdk | Client PHP với 42 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-hosting-email.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/hosting-email-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-hosting-email-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:hosting-email:ping
php artisan hitechcloud:hosting-email:endpoints
```

## Giới hạn cần tính trước

- **Cài lại sẽ xoá hosting.** Cài lại và reset tác động dịch vụ đang chạy: hãy sao lưu trước
- **Chứng chỉ là đơn có phí.** Thử lời gọi đặt mua trên OTE trước khi chạy thật
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-hosting-email-laravel-vi.pdf)
