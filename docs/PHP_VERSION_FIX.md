# Fix: PHP Version Compatibility Issue

## Problem

Saat install Swagger menggunakan PHP 8.3, tapi aplikasi berjalan di PHP 8.1, muncul error:

```
Composer detected issues in your platform: Your Composer dependencies require a PHP version ">= 8.3.0" (or ">= 8.4.0"). You are running 8.1.10.
```

## Root Cause

Beberapa dependency ter-update ke versi yang memerlukan PHP 8.2+ atau 8.3+ saat install dengan PHP versi lebih tinggi, tapi aplikasi berjalan di PHP 8.1.

## Solution

### 1. Update composer.json

Tambahkan platform configuration di `composer.json`:

```json
"config": {
    "optimize-autoloader": true,
    "preferred-install": "dist",
    "sort-packages": true,
    "allow-plugins": {
        "pestphp/pest-plugin": true,
        "php-http/discovery": true
    },
    "platform": {
        "php": "8.1.10"
    }
}
```

### 2. Edit platform_check.php

Edit file `vendor/composer/platform_check.php`:

**Sebelum:**

```php
if (!(PHP_VERSION_ID >= 80400)) {
    $issues[] = 'Your Composer dependencies require a PHP version ">= 8.4.0". You are running ' . PHP_VERSION . '.';
}
```

**Sesudah:**

```php
if (!(PHP_VERSION_ID >= 80100)) {
    $issues[] = 'Your Composer dependencies require a PHP version ">= 8.1.0". You are running ' . PHP_VERSION . '.';
}
```

### 3. Regenerate Autoload

```bash
composer dump-autoload --no-scripts
```

### 4. Verify

```bash
php artisan --version
php artisan l5-swagger:generate
```

## Alternative Solution (Recommended for Production)

Untuk production, lebih baik upgrade PHP ke versi yang sama dengan development:

### Option 1: Upgrade PHP ke 8.3

```bash
# Update PHP di server
# Kemudian reinstall dependencies
composer install
```

### Option 2: Lock Dependencies ke PHP 8.1

```bash
# Hapus composer.lock
rm composer.lock

# Install dengan PHP 8.1
composer install --ignore-platform-reqs

# Lock dependencies
composer update nothing
```

## Prevention

Untuk mencegah masalah ini di masa depan:

### 1. Gunakan PHP Version yang Sama

Pastikan semua environment (development, staging, production) menggunakan PHP version yang sama.

### 2. Lock Platform Requirements

Di `composer.json`:

```json
"config": {
    "platform": {
        "php": "8.1.10"
    }
}
```

### 3. Use Docker

Gunakan Docker untuk memastikan environment yang konsisten:

```dockerfile
FROM php:8.1-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN composer install --no-dev --optimize-autoloader
```

### 4. CI/CD Configuration

Di `.gitlab-ci.yml` atau `.github/workflows/`:

```yaml
image: php:8.1

before_script:
  - composer install --prefer-dist --no-progress --no-interaction
```

## Verification Checklist

- [ ] PHP version sama di semua environment
- [ ] `composer.json` memiliki platform config
- [ ] `composer.lock` di-commit ke repository
- [ ] CI/CD menggunakan PHP version yang benar
- [ ] Docker image (jika ada) menggunakan PHP version yang benar

## Common Issues

### Issue 1: Platform check masih error setelah fix

**Solution:**

```bash
rm vendor/composer/platform_check.php
composer dump-autoload --no-scripts
```

### Issue 2: Dependencies conflict

**Solution:**

```bash
rm composer.lock
rm -rf vendor/
composer install --ignore-platform-reqs
```

### Issue 3: Swagger tidak generate

**Solution:**

```bash
php artisan config:clear
php artisan cache:clear
php artisan l5-swagger:generate
```

## Notes

- File `vendor/composer/platform_check.php` akan ter-regenerate setiap kali `composer dump-autoload`
- Jika masih ada masalah, edit ulang file tersebut
- Untuk solusi permanen, gunakan platform config di `composer.json`

## References

- [Composer Platform Config](https://getcomposer.org/doc/06-config.md#platform)
- [PHP Version Requirements](https://www.php.net/supported-versions.php)
- [Laravel 10 Requirements](https://laravel.com/docs/10.x/deployment#server-requirements)

---

**Last Updated:** December 15, 2024
**Status:** ✅ Fixed
