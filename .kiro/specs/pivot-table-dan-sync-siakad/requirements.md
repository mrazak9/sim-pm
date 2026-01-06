# Requirements Document: Pivot Table Periode-Butir dan Sync Data SIAKAD

## Introduction

Dokumen ini menjelaskan requirements untuk implementasi dua fitur utama dalam sistem akreditasi:

1. **Pivot Table `periode_butirs`**: Relasi many-to-many antara periode akreditasi dan butir akreditasi tanpa duplikasi template
2. **Sync Data SIAKAD**: Fitur tarik data otomatis dari database SIAKAD untuk mengisi butir akreditasi

Fitur ini bertujuan untuk menghilangkan duplikasi data butir template dan mempercepat pengisian data akreditasi dengan integrasi ke sistem SIAKAD.

## Glossary

- **Pivot Table**: Tabel penghubung untuk relasi many-to-many antara dua entitas
- **Template Butir**: Master butir akreditasi yang dapat digunakan berulang kali di berbagai periode
- **Periode Butir**: Instance butir yang digunakan dalam periode akreditasi tertentu
- **SIAKAD**: Sistem Informasi Akademik yang menyimpan data dosen, mahasiswa, dll
- **Data Source**: Konfigurasi sumber data eksternal untuk sync otomatis
- **Field Mapping**: Pemetaan antara field SIAKAD dengan field form akreditasi
- **Column Mapping**: Pemetaan field form ke kolom c1-c30 di database
- **Sync Mode**: Mode sinkronisasi (merge/replace) untuk menentukan behavior update data
- **Identifier**: Field unik untuk mendeteksi data yang sama saat sync

## Requirements

### Requirement 1: Struktur Pivot Table

**User Story:** Sebagai sistem, saya ingin menggunakan pivot table untuk relasi periode-butir, sehingga template butir tidak terduplikasi dan dapat digunakan di multiple periode.

#### Acceptance Criteria

1. WHEN sistem membuat relasi periode-butir THEN sistem SHALL menggunakan tabel `periode_butirs` sebagai pivot table
2. WHEN record pivot dibuat THEN sistem SHALL menyimpan `periode_akreditasi_id`, `butir_akreditasi_id`, `urutan`, dan `is_active`
3. WHEN sistem menyimpan pivot THEN sistem SHALL enforce unique constraint pada kombinasi `periode_akreditasi_id` + `butir_akreditasi_id`
4. WHEN butir template diupdate THEN perubahan SHALL otomatis berlaku untuk semua periode yang menggunakan butir tersebut
5. WHEN periode dihapus THEN sistem SHALL menghapus semua record pivot terkait (cascade delete)

### Requirement 2: Import Butir ke Periode

**User Story:** Sebagai koordinator mutu, saya ingin import butir dari template ke periode, sehingga dapat memilih butir mana saja yang diperlukan tanpa harus import semua.

#### Acceptance Criteria

1. WHEN koordinator memilih import butir THEN sistem SHALL menampilkan daftar butir dari instrumen yang sesuai
2. WHEN koordinator memilih butir tertentu THEN sistem SHALL hanya meng-import butir yang dipilih (tidak harus semua)
3. WHEN butir di-import THEN sistem SHALL membuat record di `periode_butirs` dengan urutan default
4. WHEN butir sudah ada di periode THEN sistem SHALL mencegah import ulang butir yang sama
5. WHEN import selesai THEN sistem SHALL menampilkan jumlah butir yang berhasil di-import

### Requirement 3: Reorder Butir per Periode

**User Story:** Sebagai koordinator mutu, saya ingin mengatur ulang urutan butir per periode, sehingga urutan dapat disesuaikan dengan kebutuhan tanpa mengubah template.

#### Acceptance Criteria

1. WHEN koordinator drag-drop butir THEN sistem SHALL mengupdate field `urutan` di tabel pivot
2. WHEN urutan diubah THEN sistem SHALL memvalidasi bahwa urutan adalah angka positif unik
3. WHEN urutan diubah THEN perubahan SHALL hanya berlaku untuk periode tersebut (tidak mempengaruhi periode lain)
4. WHEN koordinator save urutan baru THEN sistem SHALL menyimpan perubahan secara batch
5. WHEN terjadi konflik urutan THEN sistem SHALL otomatis re-number urutan secara berurutan

### Requirement 4: Toggle Aktif/Nonaktif Butir

**User Story:** Sebagai koordinator mutu, saya ingin menonaktifkan butir tertentu di periode, sehingga butir tidak perlu diisi tanpa menghapus dari periode.

#### Acceptance Criteria

1. WHEN koordinator toggle butir THEN sistem SHALL mengupdate field `is_active` di tabel pivot
2. WHEN butir dinonaktifkan THEN butir SHALL tetap ada di periode tapi tidak ditampilkan di form pengisian
3. WHEN butir dinonaktifkan THEN pengisian butir yang sudah ada SHALL tetap tersimpan (tidak dihapus)
4. WHEN butir diaktifkan kembali THEN butir SHALL muncul di form pengisian dengan data yang sudah ada
5. WHEN koordinator melihat daftar butir THEN sistem SHALL menampilkan status aktif/nonaktif dengan visual indicator

### Requirement 5: Konfigurasi Data Source

**User Story:** Sebagai admin template, saya ingin mengkonfigurasi data source untuk butir, sehingga data dapat di-sync otomatis dari SIAKAD.

#### Acceptance Criteria

1. WHEN admin membuat/edit template butir THEN sistem SHALL menyediakan opsi untuk enable data source
2. WHEN data source di-enable THEN admin SHALL dapat memilih tipe data source (dosen_aktif, mahasiswa_aktif, dll)
3. WHEN tipe dipilih THEN sistem SHALL menampilkan field SIAKAD yang tersedia untuk tipe tersebut
4. WHEN admin mapping field THEN sistem SHALL menyimpan mapping antara field form dengan field SIAKAD di `metadata.data_source.field_mapping`
5. WHEN admin konfigurasi sync options THEN sistem SHALL menyimpan mode (merge/replace), identifier, dan permission flags

### Requirement 6: Sync Data dari SIAKAD

**User Story:** Sebagai PIC butir, saya ingin sync data dari SIAKAD, sehingga tidak perlu input manual data yang sudah ada di sistem.

#### Acceptance Criteria

1. WHEN PIC membuka form pengisian dengan data source enabled THEN sistem SHALL menampilkan tombol "Sync Data dari SIAKAD"
2. WHEN PIC klik sync THEN sistem SHALL mengambil filter dari periode (prodi_id, tahun, dll) jika `by_prodi` enabled
3. WHEN sistem query SIAKAD THEN sistem SHALL menggunakan connection read-only yang sesuai (siakad, legacy, gate, dll)
4. WHEN sistem query database eksternal THEN sistem SHALL hanya melakukan operasi SELECT (read-only)
5. WHEN data diterima dari SIAKAD THEN sistem SHALL transform field SIAKAD → field form → column c1-c30 sesuai mapping
6. WHEN mode adalah "merge" THEN sistem SHALL update data existing di database lokal dan insert data baru berdasarkan identifier
7. WHEN mode adalah "replace" THEN sistem SHALL menghapus semua data lama di database lokal dan insert data baru
8. WHEN sync selesai THEN sistem SHALL menampilkan summary (inserted, updated, unchanged)
9. WHEN sync gagal THEN sistem SHALL menampilkan error message yang jelas dan rollback transaction di database lokal
10. WHEN sistem menyimpan data hasil sync THEN sistem SHALL hanya menulis ke database lokal (tabel `butir_data`)

### Requirement 7: Field Mapping Transformation

**User Story:** Sebagai sistem, saya ingin melakukan transformasi field secara otomatis, sehingga data SIAKAD dapat tersimpan dengan benar di butir_data.

#### Acceptance Criteria

1. WHEN sistem transform data THEN sistem SHALL menggunakan `data_source.field_mapping` untuk mapping field SIAKAD ke field form
2. WHEN field form di-map THEN sistem SHALL menggunakan `butir_column_mappings` untuk mapping field form ke column c1-c30
3. WHEN field SIAKAD tidak ada di mapping THEN sistem SHALL mengabaikan field tersebut
4. WHEN field form tidak ada di mapping THEN field SHALL tetap kosong dan user dapat isi manual
5. WHEN data SIAKAD null/kosong THEN sistem SHALL menyimpan null di column terkait

### Requirement 8: Sync History dan Logging

**User Story:** Sebagai koordinator mutu, saya ingin melihat history sync data, sehingga dapat melacak kapan dan siapa yang melakukan sync.

#### Acceptance Criteria

1. WHEN sync berhasil THEN sistem SHALL menyimpan log di tabel `data_sync_logs` di database lokal
2. WHEN log disimpan THEN sistem SHALL mencatat `pengisian_butir_id`, `data_source_type`, `sync_at`, `synced_by`
3. WHEN log disimpan THEN sistem SHALL mencatat statistik `records_fetched`, `records_inserted`, `records_updated`, `records_unchanged`
4. WHEN sync gagal THEN sistem SHALL menyimpan log dengan status 'failed' dan `error_message` di database lokal
5. WHEN koordinator melihat history THEN sistem SHALL menampilkan 10 sync terakhir dengan informasi lengkap dari database lokal

### Requirement 9: Data Source Types

**User Story:** Sebagai sistem, saya ingin mendukung berbagai tipe data source, sehingga berbagai jenis data SIAKAD dapat di-sync.

#### Acceptance Criteria

1. WHEN sistem query tipe `dosen_aktif` THEN sistem SHALL melakukan SELECT read-only dari `sdm.ms_pegawai` dengan filter status aktif
2. WHEN sistem query tipe `dosen_per_prodi` THEN sistem SHALL melakukan SELECT read-only dengan join `sdm.ms_unit` dan filter by prodi
3. WHEN sistem query tipe `mahasiswa_aktif` THEN sistem SHALL melakukan SELECT read-only data mahasiswa dengan status aktif
4. WHEN sistem query tipe `mahasiswa_baru` THEN sistem SHALL melakukan SELECT read-only dari database mutu dengan filter periode
5. WHEN sistem query tipe `mahasiswa_lulus` THEN sistem SHALL melakukan SELECT read-only data lulusan dengan filter periode
6. WHEN sistem query tipe `penelitian` THEN sistem SHALL melakukan SELECT read-only data penelitian dosen
7. WHEN sistem query tipe `publikasi` THEN sistem SHALL melakukan SELECT read-only data publikasi dosen
8. WHEN sistem query tipe `pengabdian` THEN sistem SHALL melakukan SELECT read-only data pengabdian masyarakat
9. WHEN sistem query tipe `kerjasama` THEN sistem SHALL melakukan SELECT read-only data kerjasama institusi
10. WHEN sistem mengakses database eksternal THEN sistem SHALL tidak pernah melakukan INSERT, UPDATE, atau DELETE

### Requirement 10: Validasi dan Error Handling

**User Story:** Sebagai sistem, saya ingin memvalidasi data dan handle error dengan baik, sehingga proses sync tidak merusak data existing.

#### Acceptance Criteria

1. WHEN butir tidak memiliki data source config THEN sistem SHALL menampilkan error "Data source tidak diaktifkan"
2. WHEN koneksi ke SIAKAD gagal THEN sistem SHALL menampilkan error "Gagal terhubung ke database SIAKAD"
3. WHEN query SIAKAD error THEN sistem SHALL rollback transaction dan tidak menyimpan data partial
4. WHEN field mapping tidak valid THEN sistem SHALL menampilkan error "Konfigurasi field mapping tidak valid"
5. WHEN identifier tidak ditemukan di data THEN sistem SHALL skip record tersebut dan lanjut ke record berikutnya
6. WHEN terjadi duplicate key violation THEN sistem SHALL handle dengan graceful dan lanjut ke record berikutnya

### Requirement 11: Permission dan Access Control

**User Story:** Sebagai sistem, saya ingin enforce permission untuk sync data, sehingga hanya user yang berwenang dapat melakukan sync.

#### Acceptance Criteria

1. WHEN user bukan PIC butir THEN sistem SHALL mencegah akses tombol sync
2. WHEN periode sudah expired THEN sistem SHALL mencegah sync data
3. WHEN pengisian butir sudah approved THEN sistem SHALL mencegah sync yang akan overwrite data
4. WHEN `allow_manual_add` adalah false THEN sistem SHALL mencegah user menambah data manual
5. WHEN `allow_edit` adalah false THEN sistem SHALL mencegah user mengedit data hasil sync

### Requirement 12: UI/UX untuk Sync Data

**User Story:** Sebagai PIC butir, saya ingin UI yang jelas untuk sync data, sehingga mudah memahami proses dan hasil sync.

#### Acceptance Criteria

1. WHEN form memiliki data source THEN sistem SHALL menampilkan info box dengan deskripsi data source
2. WHEN belum pernah sync THEN sistem SHALL menampilkan "Terakhir sync: Belum pernah"
3. WHEN sync sedang berjalan THEN sistem SHALL menampilkan loading indicator dan disable tombol
4. WHEN sync selesai THEN sistem SHALL menampilkan notifikasi success dengan summary hasil
5. WHEN sync gagal THEN sistem SHALL menampilkan notifikasi error dengan pesan yang jelas
6. WHEN data hasil sync ditampilkan THEN sistem SHALL memberi badge/indicator untuk membedakan dengan data manual

## Technical Constraints

1. **Database Eksternal (Read-Only)**:

   - Database SIAKAD menggunakan PostgreSQL dengan schema terpisah (sdm, akademik, dll)
   - Connection ke SIAKAD HARUS menggunakan read-only user untuk keamanan
   - Sistem HANYA boleh melakukan operasi SELECT pada database eksternal
   - TIDAK BOLEH ada operasi INSERT, UPDATE, DELETE, atau DDL pada database eksternal

2. **Database Lokal (Read-Write)**:

   - Semua operasi write (INSERT, UPDATE, DELETE) HANYA dilakukan pada database lokal (sim_pm)
   - Tabel yang dimodifikasi: `periode_butirs`, `butir_data`, `data_sync_logs`
   - Sync harus menggunakan transaction untuk memastikan data consistency di database lokal

3. **Performance & Optimization**:
   - Query ke SIAKAD harus di-optimize untuk menghindari timeout
   - Field mapping harus fleksibel untuk mendukung berbagai struktur form
   - Batch insert/update di database lokal untuk performa optimal

## Non-Functional Requirements

1. **Performance**: Sync 1000 record harus selesai dalam < 30 detik
2. **Reliability**: Sync harus atomic (all or nothing) untuk mencegah data partial di database lokal
3. **Usability**: UI sync harus intuitif dan memberikan feedback yang jelas
4. **Maintainability**: Konfigurasi data source harus mudah ditambah/diubah tanpa code change
5. **Security**:
   - Koneksi ke SIAKAD harus menggunakan credential read-only yang aman
   - Database eksternal TIDAK BOLEH dimodifikasi oleh sistem
   - Semua write operation HANYA ke database lokal
6. **Data Integrity**:
   - Data di database eksternal (SIAKAD) tetap utuh dan tidak terpengaruh
   - Rollback hanya berlaku untuk database lokal jika terjadi error

## Success Metrics

1. Tidak ada duplikasi butir template di database
2. Waktu import butir ke periode < 5 detik untuk 100 butir
3. Success rate sync data > 95%
4. Waktu sync data < 30 detik untuk 1000 record
5. User dapat mengkonfigurasi data source tanpa bantuan developer

## Dependencies

1. Tabel `butir_akreditasis` harus sudah memiliki kolom `instrumen_id`
2. Tabel `butir_column_mappings` harus sudah ada untuk column mapping
3. Database connection ke SIAKAD harus sudah dikonfigurasi
4. Model `ButirAkreditasi` harus sudah memiliki relasi `belongsToMany` ke `PeriodeAkreditasi`

## Out of Scope

1. Sync data real-time (hanya manual trigger)
2. Bi-directional sync (SIAKAD → SIM PM only, tidak sebaliknya)
3. Conflict resolution untuk concurrent sync
4. Scheduled/automated sync (hanya manual)
5. Data transformation yang kompleks (hanya field mapping sederhana)
