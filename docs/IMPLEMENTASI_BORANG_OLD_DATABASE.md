# Dokumentasi Database Borang Akreditasi Old

## 📋 Ringkasan

Implementasi fitur akreditasi dari aplikasi lama ke aplikasi baru dengan menggunakan database legacy. Tujuannya untuk membandingkan efektivitas antara sistem lama dan baru.

**Database Target**: `simmutunewver` (legacy database)
**Connection**: `legacy` (di config/database.php)

---

## 🗄️ Struktur Tabel

### 1. Tabel: `borang_mapping_old`

**Fungsi**: Menyimpan konfigurasi/metadata untuk setiap butir akreditasi dari sistem lama

**Struktur Kolom**:

| Kolom                | Tipe         | Keterangan                            |
| -------------------- | ------------ | ------------------------------------- |
| id                   | BIGINT       | Primary key                           |
| kodebanpt            | VARCHAR(7)   | Kode edisi borang (3A, 3B, 2025, dll) |
| nobutir              | VARCHAR(10)  | Nomor butir (1, 1.a, 1.a.1, dll)      |
| tipejwbn             | CHAR(2)      | Tipe jawaban: TB, RB, IT, NA          |
| c1_label - c20_label | VARCHAR(100) | Label untuk setiap kolom data         |
| source_query         | TEXT         | Query SQL untuk tarik data eksternal  |
| source_table         | VARCHAR(100) | Tabel sumber data                     |
| is_complex           | CHAR(1)      | Y/N - apakah query kompleks           |
| description          | TEXT         | Deskripsi butir                       |
| is_active            | CHAR(1)      | Y/N - status aktif                    |
| created_at           | TIMESTAMP    | Waktu pembuatan                       |
| updated_at           | TIMESTAMP    | Waktu update terakhir                 |

**Indexes**:

- `(kodebanpt, nobutir)` - Primary lookup
- `tipejwbn` - Filter by type
- `is_active` - Filter active mappings
- UNIQUE `(kodebanpt, nobutir)` - Prevent duplicates

**Contoh Data**:

```
id | kodebanpt | nobutir | tipejwbn | c1_label      | c2_label    | source_query | source_table
1  | 3A        | 1       | TB       | Deskripsi PS  | Visi Misi   | NULL         | NULL
2  | 3A        | 2       | RB       | Nama Dosen    | Status      | SELECT ...   | ms_pegawai
3  | 3A        | 3       | IT       | Nama Dosen    | Status      | SELECT ...   | ms_pegawai
4  | 3A        | 4       | NA       | NULL          | NULL        | NULL         | NULL
```

---

### 2. Tabel: `borang_data_old`

**Fungsi**: Menyimpan data hasil input/tarik dari pengisian butir akreditasi

**Struktur Kolom**:

| Kolom        | Tipe         | Keterangan                        |
| ------------ | ------------ | --------------------------------- |
| id           | BIGINT       | Primary key                       |
| periodebanpt | VARCHAR(10)  | Periode akreditasi (FK)           |
| kodeunit     | VARCHAR(10)  | Kode unit kerja (FK)              |
| kodebanpt    | VARCHAR(7)   | Kode edisi borang (FK)            |
| nobutir      | VARCHAR(10)  | Nomor butir (FK)                  |
| c1 - c20     | TEXT         | Data hasil input/tarik            |
| t_pulltime   | TIMESTAMP    | Waktu data ditarik dari eksternal |
| pulled_from  | VARCHAR(100) | Sumber data yang ditarik          |
| notes        | TEXT         | Catatan/keterangan                |
| created_by   | VARCHAR(50)  | User yang membuat                 |
| updated_by   | VARCHAR(50)  | User yang update                  |
| created_at   | TIMESTAMP    | Waktu pembuatan                   |
| updated_at   | TIMESTAMP    | Waktu update terakhir             |

**Indexes**:

- `(periodebanpt, kodeunit)` - Primary lookup
- `(kodebanpt, nobutir)` - Lookup by butir
- `periodebanpt` - Filter by periode
- `kodeunit` - Filter by unit
- UNIQUE `(periodebanpt, kodeunit, kodebanpt, nobutir)` - Prevent duplicates

**Contoh Data**:

```
id | periodebanpt | kodeunit | kodebanpt | nobutir | c1                | c2           | c3    | t_pulltime
1  | 20241        | 0220100  | 3A        | 1       | Teknik Informatika | Menjadi unggul | NULL  | NULL
2  | 20241        | 0220100  | 3A        | 2       | Budi Santoso      | Tetap        | 1234  | 2024-01-15 10:05:00
3  | 20241        | 0220100  | 3A        | 3       | Budi Santoso      | Tetap        | 1234  | 2024-01-15 10:10:00
```

---

### 3. Tabel: `borang_sync_log_old`

**Fungsi**: Menyimpan log sinkronisasi data dari sistem lama

**Struktur Kolom**:

| Kolom            | Tipe         | Keterangan                        |
| ---------------- | ------------ | --------------------------------- |
| id               | BIGINT       | Primary key                       |
| periodebanpt     | VARCHAR(10)  | Periode akreditasi                |
| kodeunit         | VARCHAR(10)  | Kode unit kerja (null = all)      |
| kodebanpt        | VARCHAR(7)   | Kode edisi borang (null = all)    |
| nobutir          | VARCHAR(10)  | Nomor butir (null = all)          |
| sync_type        | VARCHAR(50)  | pull, push, copy, delete, etc     |
| source_table     | VARCHAR(100) | Tabel sumber data                 |
| status           | VARCHAR(20)  | pending, running, success, failed |
| total_records    | INT          | Total records yang di-sync        |
| synced_records   | INT          | Records yang berhasil             |
| failed_records   | INT          | Records yang gagal                |
| skipped_records  | INT          | Records yang di-skip              |
| error_message    | TEXT         | Pesan error                       |
| error_details    | TEXT         | Detail error                      |
| duration_seconds | INT          | Durasi sinkronisasi               |
| query_executed   | TEXT         | Query yang dijalankan             |
| triggered_by     | VARCHAR(50)  | User atau system                  |
| triggered_from   | VARCHAR(100) | Dari mana sync di-trigger         |
| started_at       | TIMESTAMP    | Waktu mulai                       |
| completed_at     | TIMESTAMP    | Waktu selesai                     |
| created_at       | TIMESTAMP    | Waktu pembuatan                   |
| updated_at       | TIMESTAMP    | Waktu update terakhir             |

**Indexes**:

- `(periodebanpt, kodeunit)` - Primary lookup
- `status` - Filter by status
- `sync_type` - Filter by type
- `created_at` - Filter by date

---

## 🚀 Cara Menjalankan Migration

### 1. Jalankan Migration

```bash
# Jalankan semua migration
php artisan migrate

# Atau jalankan migration spesifik untuk legacy database
php artisan migrate --database=legacy
```

### 2. Jalankan Seeder (Optional)

```bash
# Jalankan seeder untuk populate data mapping awal
php artisan db:seed --class=BorangMappingOldSeeder

# Atau jalankan semua seeder
php artisan db:seed
```

### 3. Verifikasi Tabel

```bash
# Cek tabel di database legacy
php artisan tinker

# Query untuk verifikasi
>>> DB::connection('legacy')->table('borang_mapping_old')->count();
>>> DB::connection('legacy')->table('borang_data_old')->count();
>>> DB::connection('legacy')->table('borang_sync_log_old')->count();
```

---

## 📝 Tipe Jawaban (tipejwbn)

### TB - Text Box / Text Area

- User input manual
- Tidak ada tarik data dari eksternal
- Contoh: Deskripsi, Visi Misi, Tujuan

### RB - Radio Button

- Tarik data dari eksternal
- User pilih salah satu opsi
- Contoh: Pilih dosen, pilih status

### IT - Input Table

- Tarik data dari eksternal dalam bentuk tabel
- Tampilkan multiple rows
- Contoh: Daftar dosen, daftar mata kuliah

### NA - No Answer

- Butir tidak perlu diisi
- Hanya tampilkan informasi
- Contoh: Butir yang tidak relevan untuk unit tertentu

---

## 🔄 Alur Sinkronisasi Data

### Untuk Tipe TB (Text Box)

```
1. Query borang_mapping_old WHERE nobutir='1' AND kodebanpt='3A'
   → Dapat: tipejwbn='TB', c1_label='Deskripsi PS', c2_label='Visi Misi'

2. Tampilkan form dengan text input
   → User input data

3. Simpan ke borang_data_old
   → c1 = "Teknik Informatika"
   → c2 = "Menjadi unggul"
```

### Untuk Tipe RB (Radio Button)

```
1. Query borang_mapping_old WHERE nobutir='2' AND kodebanpt='3A'
   → Dapat: tipejwbn='RB', source_query='SELECT ...'

2. Tarik data dari database eksternal
   → Execute source_query
   → Hasil: nama='Budi Santoso', nidn='1234'

3. Tampilkan form dengan radio button
   → User pilih opsi

4. Simpan ke borang_data_old
   → c1 = "Budi Santoso"
   → c2 = "Tetap"
   → c3 = "1234"
   → t_pulltime = now()
```

### Untuk Tipe IT (Input Table)

```
1. Query borang_mapping_old WHERE nobutir='3' AND kodebanpt='3A'
   → Dapat: tipejwbn='IT', source_query='SELECT ...'

2. Tarik data dari database eksternal
   → Execute source_query
   → Hasil: multiple rows

3. Tampilkan tabel
   → Read-only untuk data tarik
   → Optional notes field

4. Simpan ke borang_data_old (multiple rows)
   → Row 1: c1='Budi Santoso', c2='Tetap', c3='1234', c4='Lektor'
   → Row 2: c1='Siti Nurhaliza', c2='Tetap', c3='5678', c4='Asisten'
```

---

## 🔐 Foreign Keys

### borang_mapping_old

- Tidak ada foreign key (standalone configuration)

### borang_data_old

- FK ke `borang_mapping_old` (kodebanpt, nobutir)
- Optional FK ke `bp_periodebanpt` (periodebanpt)
- Optional FK ke `ms_unit` (kodeunit)

### borang_sync_log_old

- Tidak ada foreign key (log table)

---

## 📊 Contoh Query

### Get mapping untuk butir tertentu

```sql
SELECT * FROM borang_mapping_old
WHERE kodebanpt = '3A' AND nobutir = '1';
```

### Get data untuk periode dan unit tertentu

```sql
SELECT * FROM borang_data_old
WHERE periodebanpt = '20241' AND kodeunit = '0220100'
ORDER BY nobutir;
```

### Get sync log untuk periode tertentu

```sql
SELECT * FROM borang_sync_log_old
WHERE periodebanpt = '20241'
ORDER BY created_at DESC;
```

### Get failed syncs

```sql
SELECT * FROM borang_sync_log_old
WHERE status = 'failed'
ORDER BY created_at DESC;
```

---

## 🛠️ Maintenance

### Backup Data

```bash
# Backup tabel borang_mapping_old
pg_dump -h 10.10.1.55 -U postgres -d simmutunewver -t borang_mapping_old > borang_mapping_old_backup.sql

# Backup tabel borang_data_old
pg_dump -h 10.10.1.55 -U postgres -d simmutunewver -t borang_data_old > borang_data_old_backup.sql
```

### Restore Data

```bash
# Restore dari backup
psql -h 10.10.1.55 -U postgres -d simmutunewver < borang_mapping_old_backup.sql
```

### Cleanup Old Data

```sql
-- Delete data untuk periode tertentu
DELETE FROM borang_data_old WHERE periodebanpt = '20241';

-- Delete sync logs lama (lebih dari 30 hari)
DELETE FROM borang_sync_log_old WHERE created_at < NOW() - INTERVAL '30 days';
```

---

## 📌 Catatan Penting

1. **Database Connection**: Semua tabel menggunakan connection `legacy` yang terhubung ke database `simmutunewver`

2. **Unique Constraint**: Tabel `borang_data_old` memiliki unique constraint pada `(periodebanpt, kodeunit, kodebanpt, nobutir)` untuk mencegah duplikasi data

3. **Soft Delete**: Tabel ini tidak menggunakan soft delete, jadi delete adalah permanent

4. **Timestamps**: Semua tabel memiliki `created_at` dan `updated_at` untuk audit trail

5. **Performance**: Indexes sudah dioptimalkan untuk query yang sering digunakan

6. **Scalability**: Struktur FLAT (c1-c20) memudahkan penambahan kolom baru tanpa perlu alter table

---

## 🔗 Referensi

- [Dokumentasi Implementasi Borang Akreditasi](docs/implementasi_akresitasi_old/IMPLEMENTASI_BORANG_AKREDITASI.md)
- [Laravel Implementation Guide](docs/implementasi_akresitasi_old/LARAVEL_IMPLEMENTATION_GUIDE.md)
- [Database Configuration](config/database.php)

---

**Versi**: 1.0  
**Tanggal**: 22 Desember 2024  
**Status**: Ready for Implementation
