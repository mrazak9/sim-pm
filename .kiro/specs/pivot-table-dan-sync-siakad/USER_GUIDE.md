# User Guide: Sistem Akreditasi - Pivot Table & Sync Data SIAKAD

**Versi:** 1.0  
**Tanggal:** Desember 2024  
**Untuk:** Admin, PIC Akreditasi, Reviewer

---

## Daftar Isi

1. [Pengenalan](#1-pengenalan)
2. [Persiapan Awal](#2-persiapan-awal)
3. [Mengelola Template Butir](#3-mengelola-template-butir)
4. [Membuat Periode Akreditasi](#4-membuat-periode-akreditasi)
5. [Import Butir ke Periode](#5-import-butir-ke-periode)
6. [Mengelola Butir dalam Periode](#6-mengelola-butir-dalam-periode)
7. [Konfigurasi Data Source](#7-konfigurasi-data-source)
8. [Mengisi Butir Akreditasi](#8-mengisi-butir-akreditasi)
9. [Sync Data dari SIAKAD](#9-sync-data-dari-siakad)
10. [Troubleshooting](#10-troubleshooting)

---

## 1. Pengenalan

### 1.1 Apa yang Baru?

Sistem akreditasi telah diperbarui dengan dua fitur utama:

**A. Pivot Table System**

- Template butir tidak lagi diduplikasi untuk setiap periode
- Anda dapat memilih butir mana yang akan digunakan per periode
- Urutan butir dapat disesuaikan per periode
- Butir dapat diaktifkan/nonaktifkan tanpa menghapus

**B. Sync Data SIAKAD**

- Data dapat ditarik otomatis dari database SIAKAD
- Data yang ditarik dapat diedit sesuai kebutuhan
- Mendukung berbagai jenis data (dosen, mahasiswa, penelitian, dll)
- Riwayat sync tersimpan untuk audit trail

### 1.2 Manfaat

✅ Tidak ada duplikasi data butir  
✅ Perubahan template otomatis berlaku ke semua periode  
✅ Fleksibilitas dalam memilih butir per periode  
✅ Pengisian data lebih cepat dengan sync otomatis  
✅ Data selalu up-to-date dengan SIAKAD

---

## 2. Persiapan Awal

### 2.1 Login ke Sistem

1. Buka browser dan akses URL sistem akreditasi
2. Login dengan username dan password Anda
3. Pastikan Anda memiliki role yang sesuai:
   - **Admin**: Akses penuh
   - **PIC Akreditasi**: Mengisi butir
   - **Reviewer**: Review dan approve

### 2.2 Navigasi Menu

Setelah login, Anda akan melihat menu utama:

```
📊 Dashboard
📋 Akreditasi
   ├── Instrumen Akreditasi
   ├── Template Butir
   ├── Periode Akreditasi
   └── Pengisian Butir
👥 Manajemen User
⚙️ Settings
```

---

## 3. Mengelola Template Butir

### 3.1 Melihat Daftar Template Butir

**Langkah:**

1. Klik menu **Akreditasi** → **Template Butir**
2. Anda akan melihat daftar semua template butir
3. Gunakan filter untuk mencari:
   - **Instrumen**: Filter berdasarkan jenis instrumen (BAN-PT 4.0, IAPS, dll)
   - **Kategori**: Filter berdasarkan kategori butir
   - **Search**: Cari berdasarkan kode atau nama butir

**Tampilan:**

```
┌─────────────────────────────────────────────────────────────┐
│ Template Butir Akreditasi                    [+ Tambah Butir]│
├─────────────────────────────────────────────────────────────┤
│ Filter: [Instrumen ▼] [Kategori ▼] [🔍 Search...]           │
├──────┬────────────────────────┬──────────┬──────────────────┤
│ Kode │ Nama                   │ Kategori │ Instrumen        │
├──────┼────────────────────────┼──────────┼──────────────────┤
│ C.1  │ Visi, Misi, Tujuan     │ Kondisi  │ IAPS BAN-PT 4.0  │
│ C.1.1│ Visi Keilmuan          │ Kondisi  │ IAPS BAN-PT 4.0  │
│ C.1.2│ Misi Program Studi     │ Kondisi  │ IAPS BAN-PT 4.0  │
└──────┴────────────────────────┴──────────┴──────────────────┘
```

### 3.2 Menambah Template Butir Baru

**Langkah:**

1. Klik tombol **[+ Tambah Butir]**
2. Isi form:
   - **Instrumen**: Pilih instrumen akreditasi
   - **Kode**: Masukkan kode butir (contoh: C.1.1)
   - **Nama**: Nama/judul butir
   - **Deskripsi**: Penjelasan lengkap butir
   - **Kategori**: Pilih kategori (Kondisi, Kinerja, dll)
   - **Parent**: Pilih parent jika butir ini adalah sub-butir
   - **Bobot**: Bobot penilaian (opsional)
   - **Wajib Diisi**: Centang jika butir wajib diisi
3. Klik **Simpan**

**Tips:**

- Gunakan kode yang konsisten (C.1, C.1.1, C.1.2, dst)
- Pastikan parent sudah dibuat sebelum membuat sub-butir
- Deskripsi yang jelas membantu PIC saat mengisi

### 3.3 Mengedit Template Butir

**Langkah:**

1. Klik ikon **✏️ Edit** pada butir yang ingin diubah
2. Ubah data yang diperlukan
3. Klik **Simpan**

**⚠️ Perhatian:**

- Perubahan pada template akan berlaku untuk **semua periode** yang menggunakan butir ini
- Jika butir sudah diisi di beberapa periode, pertimbangkan dampaknya

### 3.4 Menghapus Template Butir

**Langkah:**

1. Klik ikon **🗑️ Hapus** pada butir yang ingin dihapus
2. Konfirmasi penghapusan

**⚠️ Perhatian:**

- Butir tidak dapat dihapus jika:
  - Memiliki sub-butir
  - Sudah digunakan di periode akreditasi
  - Sudah memiliki pengisian data

---

## 4. Membuat Periode Akreditasi

### 4.1 Membuat Periode Baru

**Langkah:**

1. Klik menu **Akreditasi** → **Periode Akreditasi**
2. Klik tombol **[+ Buat Periode]**
3. Isi form:
   - **Nama Periode**: Contoh: "Akreditasi Prodi TI 2025"
   - **Instrumen**: Pilih instrumen yang akan digunakan
   - **Jenis**: Institusi atau Program Studi
   - **Program Studi**: Pilih prodi (jika jenis = Program Studi)
   - **Unit Kerja**: Pilih unit kerja terkait
   - **Tanggal Mulai**: Tanggal mulai persiapan
   - **Deadline Pengumpulan**: Batas waktu pengumpulan dokumen
   - **Jadwal Visitasi**: Tanggal visitasi asesor (opsional)
   - **Keterangan**: Catatan tambahan
4. Klik **Simpan**

**Contoh:**

```
Nama Periode: Akreditasi Program Studi Teknik Informatika 2025
Instrumen: IAPS BAN-PT 4.0
Jenis: Program Studi
Program Studi: Teknik Informatika
Tanggal Mulai: 01 Januari 2025
Deadline: 30 Juni 2025
Status: Persiapan
```

### 4.2 Melihat Detail Periode

**Langkah:**

1. Klik nama periode pada daftar
2. Anda akan melihat:
   - **Info Periode**: Detail periode
   - **Daftar Butir**: Butir yang sudah di-import
   - **Progress**: Persentase kelengkapan pengisian
   - **Timeline**: Jadwal penting

---

## 5. Import Butir ke Periode

### 5.1 Mengapa Perlu Import?

Setelah membuat periode, Anda perlu **import butir** dari template untuk menentukan butir mana yang akan digunakan dalam periode ini.

**Keuntungan:**

- Tidak semua butir harus digunakan
- Dapat memilih butir yang relevan saja
- Urutan dapat disesuaikan

### 5.2 Cara Import Butir

**Langkah:**

1. Buka detail periode akreditasi
2. Scroll ke bagian **"Daftar Butir Akreditasi"**
3. Klik tombol **[+ Tambah Butir]**
4. Modal "Import Butir Akreditasi" akan muncul

**Tampilan Modal:**

```
┌────────────────────────────────────────────────────────┐
│ Import Butir Akreditasi                          [✕]   │
├────────────────────────────────────────────────────────┤
│ Pilih butir yang akan di-import ke periode ini         │
│                                                         │
│ [🔍 Cari kode atau nama...]  [Instrumen ▼] [Kategori ▼]│
│                                                         │
│ ☑ 5 butir dipilih dari 50 butir      [☑ Pilih Semua]  │
│                                                         │
│ ┌─────────────────────────────────────────────────┐   │
│ │ ☑ C.1   Visi, Misi, Tujuan                      │   │
│ │          📋 IAPS 4.0  🏷️ Kondisi                │   │
│ │                                                  │   │
│ │ ☑ C.1.1 Visi Keilmuan                           │   │
│ │          📋 IAPS 4.0  🏷️ Kondisi                │   │
│ │                                                  │   │
│ │ ☐ C.1.2 Misi Program Studi                      │   │
│ │          📋 IAPS 4.0  🏷️ Kondisi                │   │
│ └─────────────────────────────────────────────────┘   │
│                                                         │
│                    [Batal]  [Import 5 Butir]           │
└────────────────────────────────────────────────────────┘
```

**Langkah Detail:**

1. **Filter Instrumen**: Pilih instrumen untuk mempermudah pencarian
2. **Filter Kategori**: Filter berdasarkan kategori jika perlu
3. **Search**: Ketik kode atau nama butir untuk mencari
4. **Pilih Butir**:
   - Centang butir yang ingin di-import
   - Atau klik **"Pilih Semua"** untuk memilih semua butir yang terfilter
5. **Import**: Klik tombol **[Import X Butir]**

**Tips:**

- Import butir parent terlebih dahulu, baru sub-butir
- Gunakan filter instrumen untuk memastikan butir sesuai dengan periode
- Anda dapat import bertahap (tidak harus sekaligus)

### 5.3 Hasil Import

Setelah import berhasil, Anda akan melihat:

- Notifikasi sukses: "Berhasil import 5 butir!"
- Butir muncul di daftar butir periode
- Urutan butir sesuai urutan default dari template

---

## 6. Mengelola Butir dalam Periode

### 6.1 Melihat Daftar Butir

Setelah import, daftar butir akan tampil seperti ini:

```
┌────────────────────────────────────────────────────────────────┐
│ Daftar Butir Akreditasi                      [+ Tambah Butir]  │
├────┬──────┬─────────────────────┬──────────┬────────┬─────────┤
│ ≡  │ Kode │ Nama                │ Kategori │ Status │ Aksi    │
├────┼──────┼─────────────────────┼──────────┼────────┼─────────┤
│ ≡  │ C.1  │ Visi, Misi, Tujuan  │ Kondisi  │ ✓ Aktif│ 👁️ 🗑️  │
│ ≡  │ C.1.1│ Visi Keilmuan       │ Kondisi  │ ✓ Aktif│ 👁️ 🗑️  │
│ ≡  │ C.1.2│ Misi Program Studi  │ Kondisi  │ ⊗ Nonaktif│ 👁️ 🗑️│
└────┴──────┴─────────────────────┴──────────┴────────┴─────────┘
```

**Keterangan:**

- **≡**: Handle untuk drag-drop (reorder)
- **Status**:
  - ✓ Aktif (hijau): Butir aktif dan harus diisi
  - ⊗ Nonaktif (abu-abu): Butir tidak aktif, tidak perlu diisi
- **Aksi**:
  - 👁️: Toggle aktif/nonaktif
  - 🗑️: Hapus butir dari periode

### 6.2 Mengubah Urutan Butir (Drag & Drop)

**Langkah:**

1. Arahkan kursor ke ikon **≡** di kolom pertama
2. Klik dan tahan (cursor berubah menjadi ✊)
3. Drag ke posisi yang diinginkan
4. Lepas mouse
5. Urutan otomatis tersimpan

**Tips:**

- Urutan butir hanya berlaku untuk periode ini
- Periode lain tidak terpengaruh
- Urutan mempengaruhi tampilan saat pengisian

### 6.3 Mengaktifkan/Menonaktifkan Butir

**Cara 1: Klik Badge Status**

1. Klik badge status (✓ Aktif atau ⊗ Nonaktif)
2. Status akan toggle otomatis

**Cara 2: Klik Ikon Mata**

1. Klik ikon 👁️ di kolom aksi
2. Status akan toggle otomatis

**Kegunaan:**

- Butir nonaktif tidak perlu diisi
- Berguna jika ada butir yang tidak relevan untuk periode tertentu
- Butir nonaktif tetap tersimpan (tidak dihapus)

### 6.4 Menghapus Butir dari Periode

**Langkah:**

1. Klik ikon 🗑️ di kolom aksi
2. Konfirmasi penghapusan
3. Butir akan dihapus dari periode

**⚠️ Perhatian:**

- Butir hanya dihapus dari periode ini (tidak dari template)
- Jika butir sudah memiliki pengisian, data pengisian akan ikut terhapus
- Anda dapat import ulang butir yang sama jika diperlukan

---

## 7. Konfigurasi Data Source

### 7.1 Apa itu Data Source?

Data Source adalah fitur yang memungkinkan butir akreditasi mengambil data otomatis dari database SIAKAD.

**Contoh Use Case:**

- Butir "Daftar Dosen Tetap" → Ambil dari SIAKAD
- Butir "Mahasiswa Aktif" → Ambil dari SIAKAD
- Butir "Penelitian Dosen" → Ambil dari GATE

### 7.2 Mengaktifkan Data Source

**Langkah:**

1. Buka **Template Butir**
2. Klik **✏️ Edit** pada butir yang ingin dikonfigurasi
3. Scroll ke tab **"Data Source"**
4. Toggle **"Aktifkan Data Source"** menjadi ON
5. Pilih **Tipe Data Source**

**Tipe Data Source yang Tersedia:**

| Tipe            | Deskripsi                  | Database |
| --------------- | -------------------------- | -------- |
| Dosen Aktif     | Dosen aktif (D, AD)        | SIAKAD   |
| Dosen per Prodi | Dosen per program studi    | SIAKAD   |
| Mahasiswa Aktif | Mahasiswa aktif            | SIAKAD   |
| Mahasiswa Baru  | Mahasiswa baru per periode | Mutu     |
| Mahasiswa Lulus | Lulusan per periode        | Mutu     |
| Penelitian      | Data penelitian dosen      | GATE     |
| Publikasi       | Data publikasi dosen       | GATE     |
| Pengabdian      | Data pengabdian masyarakat | GATE     |
| Kerjasama       | Data kerjasama             | GATE     |

### 7.3 Mapping Field

Setelah memilih tipe, Anda perlu mapping field dari SIAKAD ke kolom form:

**Contoh untuk "Dosen Aktif":**

```
┌────────────────────────────────────────────────────────┐
│ Field Mapping                                          │
├────────────────────┬───────────────────┬───────────────┤
│ Kolom Form         │ Field SIAKAD      │ Status        │
├────────────────────┼───────────────────┼───────────────┤
│ Kolom 1 (NIP)      │ [nip ▼]           │ ✓ Mapped      │
│ Kolom 2 (Nama)     │ [nama ▼]          │ ✓ Mapped      │
│ Kolom 3 (NIDN)     │ [nidn ▼]          │ ✓ Mapped      │
│ Kolom 4 (Pendidikan)│ [pendidikan ▼]   │ ✓ Mapped      │
│ Kolom 5 (Jabatan)  │ [jabatan_fungsional ▼]│ ✓ Mapped  │
└────────────────────┴───────────────────┴───────────────┘
```

**Langkah:**

1. Untuk setiap kolom form, pilih field SIAKAD yang sesuai
2. Field yang tidak di-mapping akan kosong (bisa diisi manual)
3. Klik **Simpan Konfigurasi**

### 7.4 Opsi Sync

**Mode Sync:**

- **Merge**: Data baru ditambahkan, data lama diupdate jika ada perubahan
- **Replace**: Hapus semua data lama, ganti dengan data baru

**Identifier Field** (untuk mode Merge):

- Pilih field yang unik (contoh: NIP, NIM)
- Digunakan untuk mencocokkan data lama dengan data baru

**Permission:**

- ☑ **Allow Manual Add**: User bisa tambah data manual
- ☑ **Allow Edit**: User bisa edit data hasil sync
- ☑ **Allow Delete**: User bisa hapus data hasil sync

---

## 8. Mengisi Butir Akreditasi

### 8.1 Akses Form Pengisian

**Langkah:**

1. Klik menu **Akreditasi** → **Pengisian Butir**
2. Pilih periode akreditasi
3. Klik butir yang ingin diisi
4. Form pengisian akan terbuka

### 8.2 Jenis Form

Ada beberapa jenis form pengisian:

**A. Text Editor (Rich Text)**

- Untuk narasi/deskripsi
- Mendukung formatting (bold, italic, list, dll)
- Bisa upload gambar

**B. Table Form**

- Untuk data tabular
- Bisa tambah/edit/hapus baris
- Mendukung berbagai tipe kolom (text, number, date, dropdown)

**C. File Upload**

- Untuk upload dokumen pendukung
- Mendukung PDF, Word, Excel, gambar

### 8.3 Mengisi Form Table

**Langkah:**

1. Klik tombol **[+ Tambah Baris]**
2. Isi data pada setiap kolom
3. Klik **✓** untuk menyimpan baris
4. Ulangi untuk baris berikutnya

**Fitur:**

- **Edit**: Klik ikon ✏️ untuk edit baris
- **Hapus**: Klik ikon 🗑️ untuk hapus baris
- **Reorder**: Drag baris untuk mengubah urutan

---

## 9. Sync Data dari SIAKAD

### 9.1 Kapan Menggunakan Sync?

Gunakan fitur sync jika:

- Butir sudah dikonfigurasi dengan data source
- Anda ingin mengisi data dari SIAKAD
- Data di SIAKAD sudah up-to-date

### 9.2 Cara Sync Data

**Langkah:**

1. Buka form pengisian butir yang sudah dikonfigurasi data source
2. Anda akan melihat panel **"Sync Data"** di atas form
3. Klik tombol **[🔄 Sync Data]**
4. Tunggu proses sync (biasanya 5-30 detik)
5. Setelah selesai, data akan muncul di tabel

**Tampilan Panel Sync:**

```
┌────────────────────────────────────────────────────────┐
│ 🔄 Sync Data dari SIAKAD                               │
├────────────────────────────────────────────────────────┤
│ Data Source: Dosen Aktif                               │
│ Last Sync: 2 jam yang lalu                             │
│                                                         │
│ [🔄 Sync Data]  [🕐 Riwayat Sync]                      │
└────────────────────────────────────────────────────────┘
```

### 9.3 Hasil Sync

Setelah sync berhasil, Anda akan melihat:

```
┌────────────────────────────────────────────────────────┐
│ ✓ Sync Berhasil!                                  [✕]  │
├────────────────────────────────────────────────────────┤
│ Total data: 45 records                                 │
│ • +15 Data baru ditambahkan                            │
│ • ↻ 5 Data diupdate                                    │
│ • = 25 Data tidak berubah                              │
│                                                         │
│ Sync pada: 17 Des 2024, 14:30                          │
└────────────────────────────────────────────────────────┘
```

**Indikator Data Sync:**

- Baris yang baru di-sync akan memiliki badge **"Sync"** berwarna biru
- Background baris sedikit lebih terang

### 9.4 Melihat Riwayat Sync

**Langkah:**

1. Klik tombol **[🕐 Riwayat Sync]**
2. Panel riwayat akan muncul

**Tampilan Riwayat:**

```
┌────────────────────────────────────────────────────────┐
│ Riwayat Sync                                      [✕]  │
├────────────────────────────────────────────────────────┤
│ 17 Des 2024, 14:30 - oleh Admin                       │
│ ✓ Success: 45 fetched, 15 inserted, 5 updated         │
│                                                         │
│ 17 Des 2024, 10:15 - oleh Admin                       │
│ ✓ Success: 40 fetched, 40 inserted, 0 updated         │
│                                                         │
│ 16 Des 2024, 16:00 - oleh Admin                       │
│ ✗ Failed: Connection timeout                          │
└────────────────────────────────────────────────────────┘
```

### 9.5 Edit Data Hasil Sync

**Langkah:**

1. Klik ikon ✏️ pada baris yang ingin diedit
2. Ubah data yang diperlukan
3. Klik **✓** untuk menyimpan

**⚠️ Perhatian:**

- Data yang diedit manual akan tetap diedit meskipun sync ulang
- Jika mode sync = "Replace", semua data (termasuk yang diedit) akan diganti

### 9.6 Tambah Data Manual

Jika konfigurasi mengizinkan **"Allow Manual Add"**:

**Langkah:**

1. Klik tombol **[+ Tambah Baris]**
2. Isi data secara manual
3. Klik **✓** untuk menyimpan

**Perbedaan:**

- Data manual tidak memiliki badge "Sync"
- Data manual tidak terpengaruh saat sync ulang

---

## 10. Troubleshooting

### 10.1 Import Butir Gagal

**Masalah:** Tombol import tidak muncul atau error saat import

**Solusi:**

1. Pastikan periode sudah dibuat dengan benar
2. Pastikan instrumen periode sesuai dengan instrumen butir
3. Cek apakah butir sudah pernah di-import (tidak bisa import duplikat)
4. Refresh halaman dan coba lagi

### 10.2 Sync Data Gagal

**Masalah:** Error saat sync data dari SIAKAD

**Kemungkinan Penyebab & Solusi:**

**A. "Data source tidak diaktifkan"**

- Pastikan data source sudah dikonfigurasi di template butir
- Toggle "Aktifkan Data Source" harus ON

**B. "Connection timeout"**

- Koneksi ke database SIAKAD bermasalah
- Coba lagi beberapa saat kemudian
- Hubungi admin jika masalah berlanjut

**C. "Field mapping tidak lengkap"**

- Pastikan semua kolom wajib sudah di-mapping
- Cek konfigurasi field mapping di template butir

**D. "Periode sudah expired"**

- Deadline pengumpulan sudah lewat
- Hubungi admin untuk perpanjangan deadline

### 10.3 Data Tidak Muncul Setelah Sync

**Solusi:**

1. Refresh halaman (F5)
2. Cek riwayat sync untuk melihat apakah sync berhasil
3. Pastikan filter tidak menyembunyikan data
4. Cek apakah data memang ada di SIAKAD

### 10.4 Tidak Bisa Edit/Hapus Data

**Kemungkinan Penyebab:**

1. **Pengisian sudah di-approve**: Data yang sudah approved tidak bisa diedit
2. **Bukan PIC**: Hanya PIC yang ditugaskan yang bisa edit
3. **Periode expired**: Deadline sudah lewat
4. **Permission**: Konfigurasi data source tidak mengizinkan edit/delete

**Solusi:**

- Hubungi reviewer untuk un-approve jika perlu revisi
- Hubungi admin untuk perpanjangan deadline
- Hubungi admin untuk ubah permission

### 10.5 Butir Tidak Muncul di Daftar

**Solusi:**

1. Pastikan butir sudah di-import ke periode
2. Cek apakah butir dalam status "Aktif"
3. Cek filter yang diterapkan
4. Refresh halaman

---

## 11. Tips & Best Practices

### 11.1 Untuk Admin

✅ **Setup Template dengan Baik**

- Buat template butir yang lengkap dan terstruktur
- Gunakan kode yang konsisten
- Tulis deskripsi yang jelas

✅ **Konfigurasi Data Source Sejak Awal**

- Identifikasi butir mana yang bisa di-sync
- Konfigurasi field mapping dengan benar
- Test sync sebelum periode dimulai

✅ **Monitoring Progress**

- Pantau progress pengisian secara berkala
- Ingatkan PIC yang belum mengisi
- Review data yang sudah di-submit

### 11.2 Untuk PIC

✅ **Pahami Butir yang Ditugaskan**

- Baca deskripsi butir dengan teliti
- Tanyakan jika ada yang tidak jelas
- Perhatikan deadline pengumpulan

✅ **Manfaatkan Fitur Sync**

- Gunakan sync untuk data yang tersedia di SIAKAD
- Verifikasi data hasil sync
- Tambahkan data manual jika diperlukan

✅ **Simpan Draft Secara Berkala**

- Jangan tunggu sampai deadline
- Simpan progress secara berkala
- Submit untuk review jika sudah yakin

### 11.3 Untuk Reviewer

✅ **Review Secara Menyeluruh**

- Cek kelengkapan data
- Verifikasi keakuratan data
- Berikan feedback yang konstruktif

✅ **Komunikasi dengan PIC**

- Berikan catatan revisi yang jelas
- Diskusikan jika ada data yang meragukan
- Approve jika sudah sesuai

---

## 12. FAQ (Frequently Asked Questions)

**Q: Apakah perubahan template butir akan mempengaruhi periode yang sudah berjalan?**  
A: Ya, karena periode menggunakan referensi ke template (bukan duplikasi). Namun, data pengisian yang sudah ada tidak akan berubah.

**Q: Bisakah saya menggunakan butir yang sama di beberapa periode?**  
A: Ya, satu template butir bisa digunakan di banyak periode. Ini adalah keuntungan dari sistem pivot table.

**Q: Apakah data hasil sync bisa diedit?**  
A: Ya, jika konfigurasi data source mengizinkan edit. Data hasil sync dapat diedit seperti data manual.

**Q: Bagaimana jika data di SIAKAD berubah setelah sync?**  
A: Anda bisa sync ulang. Jika mode = "Merge", data akan diupdate. Jika mode = "Replace", semua data akan diganti.

**Q: Bisakah saya menghapus butir yang sudah memiliki pengisian?**  
A: Bisa, tapi data pengisian akan ikut terhapus. Pastikan Anda yakin sebelum menghapus.

**Q: Apakah sync data memerlukan koneksi internet?**  
A: Tidak, sync menggunakan koneksi internal ke database SIAKAD. Namun, Anda tetap perlu koneksi internet untuk akses sistem.

---

## 13. Kontak & Dukungan

Jika Anda mengalami masalah atau memiliki pertanyaan:

📧 **Email**: support@akreditasi.ac.id  
📞 **Telepon**: (021) 1234-5678  
💬 **WhatsApp**: 0812-3456-7890  
🕐 **Jam Kerja**: Senin-Jumat, 08:00-16:00 WIB

---

**Terima kasih telah menggunakan Sistem Akreditasi!**

_Dokumen ini akan diupdate secara berkala. Versi terbaru dapat diakses di sistem._
