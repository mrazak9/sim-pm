# 📖 Panduan Penggunaan - Riwayat Login User

## 🎯 Tujuan

Fitur ini digunakan untuk memonitor dan melihat riwayat aktivitas login user dalam sistem, dengan kemampuan filtering berdasarkan role.

## 🔗 Akses

**URL:** `http://127.0.0.1:8000/admin/manage-user/user-login`

**Menu:** Admin → Manage User → User Login

## 📋 Fitur Utama

### 1. Tampilan Data

Tabel menampilkan informasi berikut:

- **User:** Username/NIP user yang login
- **Nama:** Nama lengkap user
- **Login:** Waktu login (format: dd/MM/yyyy HH:mm:ss)
- **Logout:** Waktu logout (format: dd/MM/yyyy HH:mm:ss)
- **IP Address:** Alamat IP saat login
- **Keterangan:** Informasi browser dan OS yang digunakan

### 2. Filter Role

- Gunakan dropdown "Filter Role" untuk melihat login berdasarkan role tertentu
- Pilih "Semua Role" untuk menampilkan semua data
- Data akan otomatis ter-refresh setelah memilih role

### 3. Pengaturan Tampilan

- Gunakan dropdown "Tampilkan" untuk mengatur jumlah baris per halaman
- Pilihan: 10, 15, 20, 25, atau 30 baris
- Default: 15 baris per halaman

### 4. Sorting (Pengurutan)

- Klik pada header kolom untuk mengurutkan data
- Klik sekali lagi untuk membalik urutan (ascending ↔ descending)
- Icon panah menunjukkan status sorting:
  - ⇅ : Tidak ada sorting
  - ↑ : Ascending (A-Z, 0-9, lama-baru)
  - ↓ : Descending (Z-A, 9-0, baru-lama)
- Default: Diurutkan berdasarkan waktu login terbaru

### 5. Navigasi Halaman

Gunakan tombol navigasi di bagian bawah tabel:

- **⟪** : Ke halaman pertama
- **⟨** : Ke halaman sebelumnya
- **Angka** : Langsung ke halaman tertentu
- **⟩** : Ke halaman berikutnya
- **⟫** : Ke halaman terakhir

Info pagination menampilkan: "Menampilkan X - Y dari Z data"

## 💡 Tips Penggunaan

1. **Monitoring Login Harian:**

   - Urutkan berdasarkan "Login" (descending) untuk melihat login terbaru
   - Perhatikan kolom IP Address untuk deteksi login mencurigakan

2. **Audit Berdasarkan Role:**

   - Gunakan filter role untuk melihat aktivitas role tertentu
   - Misalnya: Filter "PP" untuk melihat login Pimpinan

3. **Analisis Durasi Session:**

   - Bandingkan waktu Login dan Logout
   - Session tanpa Logout menandakan user masih aktif atau logout tidak tercatat

4. **Identifikasi Browser/OS:**
   - Kolom Keterangan menampilkan info browser dan OS
   - Berguna untuk troubleshooting masalah kompatibilitas

## 🎨 Tampilan

### Desktop

- Tabel lebar penuh dengan semua kolom terlihat
- Hover pada baris untuk highlight
- Warna baris bergantian untuk kemudahan membaca

### Mobile/Tablet

- Tabel dapat di-scroll horizontal
- Filter dan pagination tetap mudah diakses
- Layout responsif menyesuaikan ukuran layar

## ⚠️ Catatan Penting

1. **Data Real-time:**

   - Data diambil langsung dari database legacy (gate.sc_usersession)
   - Refresh halaman untuk melihat data terbaru

2. **Multiple Roles:**

   - Jika user memiliki multiple roles, hanya role pertama yang ditampilkan
   - Untuk detail lengkap, lihat di menu User Management

3. **Performa:**

   - Dengan ~10,000 records, gunakan filter dan pagination untuk performa optimal
   - Hindari menampilkan terlalu banyak baris per halaman

4. **Hak Akses:**
   - Fitur ini hanya dapat diakses oleh Admin
   - Pastikan Anda memiliki role yang sesuai

## 🔧 Troubleshooting

### Data Tidak Muncul

- Periksa koneksi database legacy
- Pastikan tabel gate.sc_usersession memiliki data
- Cek console browser untuk error

### Filter Tidak Bekerja

- Refresh halaman dan coba lagi
- Pastikan role yang dipilih memiliki data login

### Pagination Error

- Periksa parameter URL
- Reset filter dan coba lagi

## 📞 Bantuan

Jika mengalami masalah atau memiliki pertanyaan, hubungi:

- **Tim IT Support**
- **Administrator Sistem**

---

**Versi:** 1.0  
**Terakhir Diperbarui:** 15 Desember 2025
