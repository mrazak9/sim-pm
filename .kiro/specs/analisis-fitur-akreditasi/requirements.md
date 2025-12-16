# Analisis Fitur Akreditasi - Modul Mutu

## Introduction

Dokumen ini berisi analisis lengkap tentang fitur akreditasi pada modul mutu dalam aplikasi SIM Penjaminan Mutu. Fitur akreditasi adalah fitur utama yang mengelola proses akreditasi institusi dan program studi, mulai dari persiapan data master hingga pengisian butir akreditasi dan monitoring progress.

## Glossary

- **Akreditasi**: Proses penilaian kelayakan institusi atau program studi oleh lembaga akreditasi
- **Periode Akreditasi**: Siklus waktu pelaksanaan akreditasi dengan deadline tertentu
- **Instrumen Akreditasi**: Template/standar penilaian yang digunakan (contoh: IAPT 4.0, LAM-PTKes)
- **Butir Akreditasi**: Item/kriteria penilaian dalam instrumen akreditasi
- **Pengisian Butir**: Proses pengisian data/konten untuk setiap butir akreditasi
- **PIC (Person In Charge)**: Penanggung jawab pengisian butir tertentu
- **Template Butir**: Master template butir yang dapat dicopy ke periode akreditasi
- **Lembaga Akreditasi**: Organisasi yang melakukan akreditasi (BAN-PT, LAM-PTKes, dll)

## Alur Fitur Akreditasi

### 1. Persiapan Data Master

**User Story:** Sebagai administrator sistem, saya ingin mengelola data master akreditasi, sehingga sistem siap digunakan untuk proses akreditasi.

#### Acceptance Criteria

1. WHEN administrator membuat instrumen akreditasi baru THEN sistem SHALL menyimpan informasi kode, nama, jenis (institusi/prodi/both), lembaga, dan tahun berlaku
2. WHEN administrator mengaktifkan instrumen THEN sistem SHALL menandai instrumen sebagai aktif dan dapat digunakan
3. WHEN administrator membuat template butir akreditasi THEN sistem SHALL menyimpan butir dengan kode, nama, deskripsi, kategori, bobot, dan urutan
4. WHEN template butir memiliki hierarki parent-child THEN sistem SHALL menyimpan relasi parent_id dan mencegah circular reference
5. WHEN administrator mengelola unit kerja dan program studi THEN sistem SHALL menyediakan data untuk assignment periode akreditasi

### 2. Pembuatan Periode Akreditasi

**User Story:** Sebagai koordinator mutu, saya ingin membuat periode akreditasi baru, sehingga proses akreditasi dapat dimulai dengan timeline yang jelas.

#### Acceptance Criteria

1. WHEN koordinator membuat periode akreditasi THEN sistem SHALL memvalidasi jenis akreditasi (institusi/program_studi)
2. WHEN jenis akreditasi adalah program_studi THEN sistem SHALL memerlukan program_studi_id
3. WHEN periode dibuat THEN sistem SHALL menyimpan tanggal_mulai, deadline_pengumpulan, jadwal_visitasi, dan tanggal_berakhir
4. WHEN periode dibuat THEN sistem SHALL mengecek overlap dengan periode lain untuk mencegah bentrok
5. WHEN periode dibuat THEN sistem SHALL set status default sebagai 'persiapan'
6. WHEN periode memiliki instrumen_id THEN sistem SHALL mengasosiasikan dengan instrumen akreditasi yang dipilih

### 3. Copy Butir ke Periode

**User Story:** Sebagai koordinator mutu, saya ingin meng-copy butir dari template ke periode akreditasi, sehingga tidak perlu membuat butir dari awal.

#### Acceptance Criteria

1. WHEN koordinator memilih copy dari template THEN sistem SHALL mengambil semua butir template dengan instrumen yang sesuai
2. WHEN proses copy dimulai THEN sistem SHALL memvalidasi bahwa periode belum memiliki butir
3. WHEN butir di-copy THEN sistem SHALL menyalin semua field (kode, nama, deskripsi, kategori, bobot, urutan, is_mandatory)
4. WHEN butir memiliki hierarki parent-child THEN sistem SHALL mempertahankan struktur hierarki dengan mapping parent_id yang baru
5. WHEN copy selesai THEN sistem SHALL menyimpan template_id untuk referensi ke butir asli
6. WHEN koordinator memilih copy dari periode lain THEN sistem SHALL meng-copy butir dari periode sumber ke periode target

### 4. Pengisian Butir Akreditasi

**User Story:** Sebagai PIC butir, saya ingin mengisi konten untuk butir akreditasi yang ditugaskan, sehingga data akreditasi dapat terkumpul.

#### Acceptance Criteria

1. WHEN PIC membuat pengisian butir baru THEN sistem SHALL memvalidasi bahwa pengisian untuk periode dan butir tersebut belum ada
2. WHEN pengisian dibuat THEN sistem SHALL set status default sebagai 'draft'
3. WHEN PIC mengisi konten THEN sistem SHALL menyimpan konten (rich text), konten_plain, dan files
4. WHEN PIC mengisi form dinamis THEN sistem SHALL memvalidasi form_data sesuai dengan form_config butir
5. WHEN PIC mengisi data tabel (column mapping) THEN sistem SHALL menyimpan data ke tabel butir_data
6. WHEN pengisian diupdate THEN sistem SHALL menghitung completion_percentage secara otomatis
7. WHEN completion_percentage mencapai 100% THEN sistem SHALL set is_complete menjadi true
8. WHEN deadline periode terlewati THEN sistem SHALL mencegah perubahan pada pengisian butir

### 5. Workflow Review dan Approval

**User Story:** Sebagai reviewer, saya ingin mereview dan menyetujui pengisian butir, sehingga kualitas data akreditasi terjamin.

#### Acceptance Criteria

1. WHEN PIC submit pengisian THEN sistem SHALL memvalidasi bahwa status adalah 'draft' atau 'revision'
2. WHEN PIC submit pengisian THEN sistem SHALL memvalidasi bahwa is_complete adalah true
3. WHEN pengisian di-submit THEN sistem SHALL mengubah status menjadi 'submitted' dan menyimpan submitted_at
4. WHEN reviewer memulai review THEN sistem SHALL mengubah status menjadi 'review'
5. WHEN reviewer approve pengisian THEN sistem SHALL mengubah status menjadi 'approved' dan menyimpan reviewed_by, reviewed_at, review_notes
6. WHEN reviewer reject pengisian THEN sistem SHALL mengubah status menjadi 'revision' dan mewajibkan review_notes
7. WHEN status adalah 'revision' THEN PIC SHALL dapat mengubah pengisian dan submit ulang

### 6. Monitoring Progress

**User Story:** Sebagai koordinator mutu, saya ingin memonitor progress pengisian akreditasi, sehingga dapat memastikan semua butir terisi tepat waktu.

#### Acceptance Criteria

1. WHEN koordinator melihat dashboard periode THEN sistem SHALL menampilkan total_butir, total_filled, total_unfilled
2. WHEN koordinator melihat statistik THEN sistem SHALL menampilkan jumlah pengisian per status (draft, submitted, review, revision, approved)
3. WHEN koordinator melihat progress THEN sistem SHALL menghitung completion_percentage berdasarkan (filled_butir / total_butir) \* 100
4. WHEN koordinator melihat progress per kategori THEN sistem SHALL menampilkan breakdown per kategori butir
5. WHEN koordinator melihat aktivitas terkini THEN sistem SHALL menampilkan 10 pengisian terakhir yang diupdate
6. WHEN koordinator melihat performa PIC THEN sistem SHALL menampilkan statistik per PIC (total_butir, approved_butir, avg_completion)
7. WHEN mendekati deadline THEN sistem SHALL menampilkan alert untuk butir yang belum selesai

### 7. Gap Analysis

**User Story:** Sebagai koordinator mutu, saya ingin melihat gap analysis, sehingga dapat mengidentifikasi butir yang belum lengkap dan mengambil tindakan.

#### Acceptance Criteria

1. WHEN koordinator request gap analysis THEN sistem SHALL mengidentifikasi missing_butir (butir tanpa pengisian)
2. WHEN koordinator melihat gap THEN sistem SHALL mengidentifikasi incomplete_butir (status draft)
3. WHEN koordinator melihat gap THEN sistem SHALL mengidentifikasi butir yang needs_revision
4. WHEN koordinator melihat gap THEN sistem SHALL mengidentifikasi mandatory_not_approved (butir wajib belum approved)
5. WHEN koordinator melihat gap per kategori THEN sistem SHALL menampilkan total, completed, missing, incomplete per kategori
6. WHEN koordinator melihat summary THEN sistem SHALL menghitung readiness_score dan mandatory_score
7. WHEN koordinator melihat rekomendasi THEN sistem SHALL memberikan action items berdasarkan gap yang ditemukan

### 8. Version Control

**User Story:** Sebagai PIC butir, saya ingin melihat history perubahan pengisian, sehingga dapat melacak revisi dan restore jika diperlukan.

#### Acceptance Criteria

1. WHEN pengisian butir diupdate THEN sistem SHALL menyimpan snapshot versi sebelumnya
2. WHEN versi disimpan THEN sistem SHALL menyimpan version_number, user_id, konten, status, change_type, change_summary
3. WHEN PIC melihat history THEN sistem SHALL menampilkan semua versi dengan informasi user dan waktu
4. WHEN PIC compare versi THEN sistem SHALL menampilkan perbedaan antara dua versi
5. WHEN PIC restore versi lama THEN sistem SHALL menyimpan versi current sebelum restore dan membuat versi baru setelah restore

### 9. Document Management

**User Story:** Sebagai PIC butir, saya ingin mengelola dokumen pendukung akreditasi, sehingga bukti-bukti dapat terlampir dengan baik.

#### Acceptance Criteria

1. WHEN PIC upload dokumen THEN sistem SHALL menyimpan file_path, file_type, file_size, uploaded_by
2. WHEN dokumen di-upload THEN sistem SHALL mengasosiasikan dengan periode_akreditasi_id
3. WHEN dokumen dikaitkan dengan butir THEN sistem SHALL menyimpan relasi many-to-many di tabel butir_dokumen
4. WHEN dokumen dihapus THEN sistem SHALL menghapus file dari storage
5. WHEN PIC melihat dokumen THEN sistem SHALL menampilkan file_size_formatted dan file_url

### 10. Deadline Management

**User Story:** Sebagai sistem, saya ingin enforce deadline pengumpulan, sehingga integritas data terjaga setelah deadline.

#### Acceptance Criteria

1. WHEN sistem mengecek deadline THEN sistem SHALL membandingkan deadline_pengumpulan dengan tanggal sekarang
2. WHEN deadline terlewati THEN sistem SHALL set is_expired menjadi true
3. WHEN deadline terlewati THEN sistem SHALL mencegah create, update, delete pengisian butir
4. WHEN deadline terlewati THEN sistem SHALL mencegah submit, approve, reject pengisian butir
5. WHEN koordinator melihat sisa waktu THEN sistem SHALL menghitung sisa_hari dari deadline

## Struktur Data

### Tabel Utama

1. **instrumen_akreditasis**: Master instrumen (IAPT 4.0, LAM-PTKes, dll)
2. **periode_akreditasis**: Periode/siklus akreditasi dengan timeline
3. **butir_akreditasis**: Item penilaian (template atau per periode)
4. **pengisian_butirs**: Data pengisian untuk setiap butir
5. **dokumen_akreditasis**: Dokumen pendukung
6. **butir_column_mappings**: Konfigurasi kolom untuk data tabel
7. **butir_data**: Data tabel untuk butir dengan column mapping
8. **pengisian_butir_versions**: History versi pengisian
9. **butir_comments**: Komentar pada pengisian butir
10. **pengisian_butir_locks**: Lock untuk concurrent editing

### Relasi Antar Tabel

```
instrumen_akreditasis (1) -----> (N) periode_akreditasis
periode_akreditasis (1) -----> (N) butir_akreditasis
periode_akreditasis (1) -----> (N) pengisian_butirs
periode_akreditasis (1) -----> (N) dokumen_akreditasis
butir_akreditasis (1) -----> (N) pengisian_butirs
butir_akreditasis (1) -----> (N) butir_column_mappings
butir_akreditasis (N) <-----> (N) dokumen_akreditasis (via butir_dokumen)
pengisian_butirs (1) -----> (N) butir_data
pengisian_butirs (1) -----> (N) pengisian_butir_versions
pengisian_butirs (1) -----> (N) butir_comments
pengisian_butirs (1) -----> (1) pengisian_butir_locks
```

## Status Flow

### Status Periode Akreditasi

```
persiapan -> pengisian -> review -> selesai
```

### Status Pengisian Butir

```
draft -> submitted -> review -> approved
              |          |
              v          v
           revision <----+
```

## Fitur Tambahan

### 1. Dynamic Form Builder

- Butir dapat memiliki form_config di metadata
- Form dapat berupa: text, textarea, number, date, select, checkbox, radio, file
- Validasi otomatis berdasarkan konfigurasi form

### 2. Column Mapping System

- Butir dapat memiliki tabel data dengan kolom c1-c30
- Setiap kolom dapat dikonfigurasi: label, type, is_required, validation_rules
- Data disimpan di tabel butir_data dengan struktur fleksibel

### 3. Concurrent Editing Lock

- Mencegah konflik saat multiple user edit bersamaan
- Lock otomatis expire setelah durasi tertentu
- User dapat force unlock jika diperlukan

### 4. Predicted Score Calculation

- Menghitung prediksi skor berdasarkan bobot butir
- Breakdown per kategori
- Identifikasi butir yang perlu improvement

## Kesimpulan

Fitur akreditasi adalah sistem yang komprehensif dengan alur:

1. **Setup**: Instrumen → Template Butir
2. **Persiapan**: Periode → Copy Butir
3. **Eksekusi**: Assign PIC → Pengisian → Submit
4. **Review**: Review → Approve/Reject
5. **Monitoring**: Dashboard → Gap Analysis → Action

Sistem mendukung berbagai jenis input (rich text, dynamic form, tabel data), version control, document management, dan deadline enforcement untuk memastikan proses akreditasi berjalan terstruktur dan terdokumentasi dengan baik.
