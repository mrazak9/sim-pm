# Settings System Documentation

## Overview

Sistem settings untuk konfigurasi umum aplikasi dengan key-value pattern yang fleksibel dan caching otomatis.

## Database Structure

Tabel: `settings`

| Column      | Type      | Description                                                 |
| ----------- | --------- | ----------------------------------------------------------- |
| id          | bigint    | Primary key                                                 |
| key         | string    | Setting key (unique)                                        |
| value       | text      | Setting value                                               |
| type        | string    | Data type: text, image, file, boolean, json                 |
| group       | string    | Setting group: general, appearance, email, system, features |
| description | text      | Setting description                                         |
| is_public   | boolean   | Can be accessed without authentication                      |
| created_at  | timestamp | Created timestamp                                           |
| updated_at  | timestamp | Updated timestamp                                           |

## Usage

### 1. Get Setting Value

```php
// Menggunakan helper function
$appName = setting('app_name');
$appName = setting('app_name', 'Default Name'); // dengan default value

// Menggunakan Model
use App\Models\Setting;
$appName = Setting::get('app_name');
$appName = Setting::get('app_name', 'Default Name');
```

### 2. Set Setting Value

```php
// Menggunakan helper function
set_setting('app_name', 'SIM-PM Baru');
set_setting('logo', '/storage/logo.png', 'image', 'appearance');

// Menggunakan Model
use App\Models\Setting;
Setting::set('app_name', 'SIM-PM Baru');
Setting::set('logo', '/storage/logo.png', 'image', 'appearance');
```

### 3. Get All Settings

```php
// Menggunakan helper function
$allSettings = setting(); // returns array

// Menggunakan Model
use App\Models\Setting;
$allSettings = Setting::getAllSettings();
```

### 4. Get Settings by Group

```php
use App\Models\Setting;

$generalSettings = Setting::getByGroup('general');
$appearanceSettings = Setting::getByGroup('appearance');
$emailSettings = Setting::getByGroup('email');
```

### 5. Clear Cache

```php
use App\Models\Setting;

Setting::clearCache();
```

## Setting Groups

### 1. General Settings

- `app_name` - Nama aplikasi
- `app_description` - Deskripsi aplikasi
- `app_version` - Versi aplikasi
- `institution_name` - Nama institusi
- `institution_address` - Alamat institusi
- `institution_phone` - Nomor telepon
- `institution_email` - Email institusi
- `institution_website` - Website institusi

### 2. Appearance Settings

- `logo` - Logo aplikasi
- `logo_dark` - Logo dark mode
- `favicon` - Favicon
- `primary_color` - Warna utama
- `sidebar_expanded_default` - Sidebar expanded by default

### 3. Email Settings

- `email_from_address` - Email pengirim
- `email_from_name` - Nama pengirim

### 4. System Settings

- `maintenance_mode` - Mode maintenance
- `maintenance_message` - Pesan maintenance
- `timezone` - Timezone aplikasi
- `date_format` - Format tanggal
- `time_format` - Format waktu

### 5. Feature Flags

- `enable_registration` - Aktifkan registrasi
- `enable_notifications` - Aktifkan notifikasi

## Data Types

- `text` - String biasa
- `image` - Path ke file gambar
- `file` - Path ke file
- `boolean` - true/false
- `json` - JSON object/array
- `integer` - Angka bulat
- `float` - Angka desimal

## Caching

Semua settings di-cache selama 1 jam (3600 detik). Cache otomatis di-clear ketika:

- Setting di-update
- Setting di-delete
- Manual clear dengan `Setting::clearCache()`

## Example Usage in Controller

```php
<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllSettings();
        return response()->json($settings);
    }

    public function getByGroup($group)
    {
        $settings = Setting::getByGroup($group);
        return response()->json($settings);
    }

    public function update(Request $request)
    {
        foreach ($request->settings as $key => $value) {
            Setting::set($key, $value);
        }

        return response()->json(['message' => 'Settings updated successfully']);
    }
}
```

## Example Usage in Blade

```blade
<h1>{{ setting('app_name') }}</h1>
<p>{{ setting('app_description') }}</p>

@if(setting('logo'))
    <img src="{{ asset(setting('logo')) }}" alt="Logo">
@endif

@if(setting('maintenance_mode'))
    <div class="alert alert-warning">
        {{ setting('maintenance_message') }}
    </div>
@endif
```

## Example Usage in Vue/React

```javascript
// Fetch settings from API
const settings = await axios.get('/api/settings');

// Use in component
<template>
  <div>
    <h1>{{ settings.app_name }}</h1>
    <img :src="settings.logo" v-if="settings.logo" />
  </div>
</template>
```

## Migration Commands

```bash
# Run migration
php artisan migrate

# Seed default settings
php artisan db:seed --class=SettingSeeder

# Rollback
php artisan migrate:rollback
```

## Notes

- Settings dengan `is_public = true` dapat diakses tanpa autentikasi
- Settings dengan `is_public = false` hanya untuk internal/admin
- Gunakan type yang sesuai untuk auto-casting value
- Cache otomatis di-manage oleh model
