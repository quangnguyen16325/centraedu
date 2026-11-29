# PHP 8.1 Compatibility - Quick Start

## ⚡ Giải pháp nhanh

Sau khi `composer install` hoặc `composer update`, chạy lệnh này:

```bash
d:\xampp8.1\php\php.exe fix-php81.php
```

Script sẽ tự động fix tất cả các vấn đề PHP 8.1 trong vendor!

## 📋 Quy trình làm việc

### 1. Clone project lần đầu

```bash
git clone <repo-url>
cd vku_dt
d:\xampp8.1\php\php.exe composer.phar install
d:\xampp8.1\php\php.exe fix-php81.php
```

### 2. Sau khi composer update

```bash
d:\xampp8.1\php\php.exe composer.phar update
d:\xampp8.1\php\php.exe fix-php81.php
```

### 3. Kiểm tra

```bash
# Test artisan
d:\xampp8.1\php\php.exe artisan --version

# Test web
# Mở browser: http://localhost/vku_dt
```

## 🔧 File quan trọng

- `fix-php81.php` - Script tự động fix (COMMIT VÀO GIT!)
- `patches/` - Thư mục chứa patch files (tham khảo)
- `patches/README.md` - Tài liệu chi tiết

## ⚠️ Lưu ý

- **LUÔN LUÔN** chạy `fix-php81.php` sau `composer install/update`
- **KHÔNG** sửa trực tiếp file trong `vendor/`
- **COMMIT** file `fix-php81.php` vào Git
- Mọi người trong team đều cần chạy script này

## 🎯 Lộ trình dài hạn

Đây là giải pháp tạm thời. Nên nâng cấp lên:
- Laravel 8.x (PHP 8.0/8.1)
- Laravel 9.x (PHP 8.0+)
- Laravel 10.x (PHP 8.1+)

## 🐛 Troubleshooting

### Lỗi HTTP 500
```bash
# Xem log
tail -f storage/logs/laravel.log

# Clear cache
d:\xampp8.1\php\php.exe artisan cache:clear
d:\xampp8.1\php\php.exe artisan config:clear
d:\xampp8.1\php\php.exe artisan view:clear
```

### Script không fix được
```bash
# Chạy lại với output chi tiết
d:\xampp8.1\php\php.exe fix-php81.php

# Kiểm tra quyền file
# Đảm bảo vendor/ có quyền write
```
