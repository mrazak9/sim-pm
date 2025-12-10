# Menu Settings - User Guide

## Akses Menu Settings

Menu **Pengaturan** dapat diakses melalui sidebar, terletak di bagian bawah sebelum User Profile.

### Icon Menu

- **Expanded**: Icon gear + text "Pengaturan"
- **Collapsed**: Icon gear saja dengan tooltip "Pengaturan"

## Halaman Settings

Halaman settings terbagi menjadi 4 tab:

### 1. Tab Umum (General)

Pengaturan informasi dasar aplikasi dan institusi:

- **Nama Aplikasi** - Nama aplikasi yang ditampilkan
- **Versi Aplikasi** - Versi aplikasi saat ini
- **Deskripsi Aplikasi** - Deskripsi singkat aplikasi
- **Nama Institusi** - Nama institusi/universitas
- **Email Institusi** - Email kontak institusi
- **Telepon Institusi** - Nomor telepon institusi
- **Website Institusi** - URL website institusi
- **Alamat Institusi** - Alamat lengkap institusi

### 2. Tab Tampilan (Appearance)

Pengaturan tampilan visual aplikasi:

- **Warna Utama** - Warna tema utama aplikasi (color picker)
- **Sidebar Expanded Default** - Sidebar terbuka/tertutup saat pertama kali load

> **Catatan**: Fitur upload logo dan favicon akan ditambahkan di versi berikutnya

### 3. Tab Sistem (System)

Pengaturan sistem dan format:

- **Mode Maintenance** - Aktifkan/nonaktifkan mode maintenance
- **Pesan Maintenance** - Pesan yang ditampilkan saat maintenance
- **Timezone** - Zona waktu aplikasi (default: Asia/Jakarta)
- **Format Tanggal** - Format tampilan tanggal (default: d/m/Y)
- **Format Waktu** - Format tampilan waktu (default: H:i)

### 4. Tab Fitur (Features)

Toggle fitur-fitur aplikasi:

- **Registrasi User Baru** - Izinkan user baru untuk mendaftar
- **Notifikasi** - Aktifkan sistem notifikasi

## Cara Menggunakan

1. **Navigasi ke Menu Settings**

   - Klik menu "Pengaturan" di sidebar

2. **Pilih Tab**

   - Klik tab yang ingin diubah (Umum, Tampilan, Sistem, atau Fitur)

3. **Edit Settings**

   - Ubah nilai sesuai kebutuhan
   - Untuk toggle (switch), klik untuk mengaktifkan/menonaktifkan

4. **Simpan Perubahan**

   - Klik tombol "Simpan Perubahan" di bagian bawah
   - Tunggu konfirmasi "Pengaturan berhasil disimpan"

5. **Reset (Opsional)**
   - Klik tombol "Reset" untuk membatalkan perubahan dan reload data dari server

## Permissions

- Menu Settings hanya dapat diakses oleh user yang sudah login (authenticated)
- Untuk production, sebaiknya tambahkan role/permission check untuk admin only

## API Endpoints

Settings menggunakan endpoint berikut:

- `GET /api/settings` - Get all settings (grouped)
- `PUT /api/settings` - Update multiple settings
- `GET /api/settings/public` - Get public settings (no auth)

## Tips

1. **Backup Settings**: Sebelum mengubah settings penting, catat nilai lama
2. **Test Changes**: Setelah mengubah settings, test aplikasi untuk memastikan berfungsi normal
3. **Maintenance Mode**: Gunakan dengan hati-hati, akan memblokir akses user
4. **Format Date/Time**: Gunakan format PHP date() yang valid

## Troubleshooting

### Settings tidak tersimpan

- Pastikan koneksi internet stabil
- Check console browser untuk error
- Pastikan user memiliki permission yang sesuai

### Settings tidak muncul

- Refresh halaman (Ctrl+F5)
- Clear cache browser
- Check apakah migration sudah dijalankan
- Check apakah seeder sudah dijalankan

### Error saat load settings

- Check API endpoint di Network tab browser
- Pastikan backend server running
- Check database connection
- Check log Laravel di `storage/logs/laravel.log`

## Development Notes

### Menambah Setting Baru

1. Tambahkan di seeder (`database/seeders/SettingSeeder.php`)
2. Run seeder: `php artisan db:seed --class=SettingSeeder`
3. Tambahkan field di Vue component (`resources/js/views/settings/SettingsList.vue`)

### Menggunakan Setting di Code

```php
// PHP
$appName = setting('app_name');
$logo = setting('logo', '/default-logo.png');

// Set setting
set_setting('app_name', 'New Name');
```

```javascript
// JavaScript/Vue
const settings = await axios.get("/api/settings/public");
console.log(settings.data.data.app_name);
```
