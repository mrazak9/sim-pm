# Quick Start Guide - Admin Dashboard

## 🚀 Akses Cepat

```
http://127.0.0.1:8000/admin
```

## ✅ Prerequisites

- [x] Laravel server running (`php artisan serve`)
- [x] Vite dev server running (`npm run dev`)
- [x] User sudah login
- [x] Database gate sudah ada data

## 📋 Langkah Cepat

### 1. Cek Database (30 detik)

```bash
php check_gate_tables.php
```

**Expected Output:**

```
✓ Connection successful
✓ Table sc_usersession found
✓ Table sc_role found
✓ Table sc_userrole found
```

### 2. Generate Data Test (Opsional - 1 menit)

Jika tidak ada data login:

```bash
php artisan db:seed --class=AdminDashboardTestSeeder
```

### 3. Start Servers (1 menit)

```bash
# Terminal 1 - Laravel
php artisan serve

# Terminal 2 - Vite
npm run dev
```

### 4. Login & Akses (30 detik)

1. Buka browser: `http://127.0.0.1:8000/login`
2. Login dengan credentials
3. Akses: `http://127.0.0.1:8000/admin`

## 🎯 Yang Harus Terlihat

### ✅ Checklist Visual

- [ ] 3 kartu statistik di atas (Total Login, Waktu Terbanyak, Browser Populer)
- [ ] Dropdown "Ganti Role" (jika user punya role)
- [ ] Grafik line chart "User Login 2 Minggu Terakhir"
- [ ] Grafik pie chart "Perbandingan Waktu Login"
- [ ] 2 grafik donut "Perbandingan Penggunaan Browser"
- [ ] Button "Refresh" di kanan atas

### ✅ Checklist Fungsional

- [ ] Semua grafik menampilkan data
- [ ] Hover pada grafik menampilkan tooltip
- [ ] Klik "Refresh" memuat ulang data
- [ ] Ganti role (jika ada) menampilkan notifikasi
- [ ] Tidak ada error di browser console

## 🐛 Troubleshooting Cepat

### Grafik Kosong?

```bash
# Generate data dummy
php artisan db:seed --class=AdminDashboardTestSeeder
# Refresh browser
```

### Error 401?

```bash
# Login ulang
# Atau cek token di DevTools > Application > Local Storage
```

### Error 500?

```bash
# Cek Laravel log
tail -f storage/logs/laravel.log
```

### Grafik Tidak Muncul?

```bash
# Rebuild assets
npm run build
# Clear browser cache (Ctrl+Shift+R)
```

## 📊 Test API Manual

### Test dengan cURL

```bash
# Login dulu, ambil token
TOKEN="your_token_here"

# Test login statistics
curl -H "Authorization: Bearer $TOKEN" \
     http://127.0.0.1:8000/api/admin/login-statistics

# Test time distribution
curl -H "Authorization: Bearer $TOKEN" \
     http://127.0.0.1:8000/api/admin/login-time-distribution

# Test browser stats
curl -H "Authorization: Bearer $TOKEN" \
     http://127.0.0.1:8000/api/admin/browser-statistics

# Test user roles
curl -H "Authorization: Bearer $TOKEN" \
     http://127.0.0.1:8000/api/admin/user-roles
```

### Test dengan Browser DevTools

1. Buka DevTools (F12)
2. Tab Network
3. Refresh halaman
4. Cek request ke `/api/admin/*`
5. Verify response 200 OK

## 🎨 Fitur yang Bisa Dicoba

### 1. Refresh Data

- Klik button "Refresh" di kanan atas
- Lihat loading animation
- Tunggu toast notification "Data berhasil diperbarui"

### 2. Ganti Role (jika ada)

- Pilih role dari dropdown
- Klik atau tekan Enter
- Lihat badge "Role Aktif" berubah
- Lihat toast notification "Role berhasil diubah"

### 3. Hover Grafik

- Hover mouse di atas grafik
- Lihat tooltip dengan detail data
- Coba di semua 3 grafik

### 4. Responsive Test

- Resize browser window
- Cek layout di mobile size (< 768px)
- Cek layout di tablet size (768px - 1024px)
- Cek layout di desktop size (> 1024px)

## 📱 Mobile View

### Cara Test

1. Buka DevTools (F12)
2. Toggle device toolbar (Ctrl+Shift+M)
3. Pilih device (iPhone, iPad, dll)
4. Refresh halaman

### Yang Harus Terlihat

- Kartu statistik stack vertical (1 kolom)
- Grafik stack vertical (1 kolom)
- Button refresh tetap accessible
- Dropdown role tetap usable

## 🔍 Debug Mode

### Enable Debug

```javascript
// Di browser console
localStorage.setItem("debug", "true");
location.reload();
```

### Disable Debug

```javascript
localStorage.removeItem("debug");
location.reload();
```

## 📈 Performance Check

### Lighthouse Audit

1. Buka DevTools
2. Tab Lighthouse
3. Pilih "Performance"
4. Klik "Analyze page load"

**Target Scores:**

- Performance: > 80
- Accessibility: > 90
- Best Practices: > 90

### Network Analysis

1. Tab Network
2. Refresh halaman
3. Check:
   - Total requests: ~10-15
   - Total size: < 2 MB
   - Load time: < 3 seconds

## 🎓 Next Steps

### Untuk Development

1. Baca [FRONTEND_FEATURES.md](./FRONTEND_FEATURES.md)
2. Baca [ADMIN_HOME_README.md](./ADMIN_HOME_README.md)
3. Explore kode di `resources/js/views/admin/AdminHome.vue`

### Untuk Customization

1. Ubah warna di Tailwind classes
2. Tambah chart baru
3. Modifikasi API endpoints
4. Tambah filter/date range

### Untuk Production

1. Build assets: `npm run build`
2. Optimize database indexes
3. Setup caching
4. Configure monitoring

## 📞 Need Help?

### Documentation

- [SETUP_ADMIN_DASHBOARD.md](./SETUP_ADMIN_DASHBOARD.md) - Detailed setup
- [BUGFIX_ADMIN_DASHBOARD.md](./BUGFIX_ADMIN_DASHBOARD.md) - Known issues
- [IMPLEMENTATION_SUMMARY.md](./IMPLEMENTATION_SUMMARY.md) - Complete overview

### Check Logs

```bash
# Laravel
tail -f storage/logs/laravel.log

# Vite
# Check terminal where npm run dev is running

# PostgreSQL
# Check your PostgreSQL log location
```

### Common Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Rebuild assets
npm run build

# Reset database (CAUTION!)
php artisan migrate:fresh --seed
```

## ✨ Success Indicators

Jika semua berjalan dengan baik, Anda akan melihat:

✅ Halaman load dalam < 3 detik
✅ 3 grafik menampilkan data
✅ Tidak ada error di console
✅ Smooth animations
✅ Responsive di semua ukuran layar
✅ API response < 1 detik
✅ Toast notifications muncul
✅ Role switcher berfungsi (jika ada role)

## 🎉 Selamat!

Dashboard Admin SIM sudah siap digunakan! 🚀

Untuk pertanyaan lebih lanjut, silakan cek dokumentasi lengkap atau hubungi tim development.
