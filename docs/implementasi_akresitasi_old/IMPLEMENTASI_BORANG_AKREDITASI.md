# Dokumentasi Implementasi Sistem Borang Akreditasi

## 1. Ringkasan Eksekutif

Dokumen ini menjelaskan analisis dan rencana implementasi sistem pengisian borang akreditasi dari aplikasi lama (PHP) ke aplikasi baru (Laravel). Sistem ini mengelola pengisian butir akreditasi untuk berbagai edisi dan program studi.

**Status**: Rencana Implementasi
**Database**: PostgreSQL (shared dengan aplikasi lama)
**Tabel Baru**: `borang_mapping`, `borang_data`
**Tabel Existing**: `bp_butirbanpt`, `bp_periodebanpt`, `bp_banpt`, `ms_unit`, `bp_settingborang_ui`

---

## 2. Analisis Halaman Existing

### 2.1 Halaman: `data_periodebanpt.php`

**Fungsi**: Mengelola periode pengisian akreditasi dan mapping edisi akreditasi ke unit kerja

**Alur Proses**:

```
1. User membuka halaman periode akreditasi
2. Tampilkan form input:
   - Semester (dropdown)
   - Tahun (dropdown)
   - Nama Periode BAN-PT (text)
   - Tanggal Awal/Akhir Pengisian (date)
   - Tanggal Awal/Akhir Penilaian (date)
   - Is Aktif (checkbox)

3. User klik "Simpan" → Simpan ke tabel bp_periodebanpt
4. User klik "Simpan Centang" → Simpan mapping edisi ke unit ke tabel bp_settingborang_ui
5. User klik "Hapus Centang" → Hapus mapping edisi dari unit
```

**Tabel yang Digunakan**:

- `bp_periodebanpt` - Data periode akreditasi
- `bp_settingborang_ui` - Mapping edisi akreditasi ke unit kerja
- `bp_banpt` - Referensi edisi akreditasi
- `ms_unit` - Referensi unit kerja

**Key Fields**:

```
bp_periodebanpt:
- periodebanpt (PK) - Format: YYYYS (2024 + 1/2)
- semester - 1 atau 2
- tahun - Tahun akademik
- namaperiodebanpt - Nama periode
- tglawal, tglakhir - Tanggal pengisian
- tglawalnilai, tglakhirnilai - Tanggal penilaian
- isaktif - Y/N

bp_settingborang_ui:
- periodebanpt (FK)
- kodeunit (FK)
- kodebanpt (FK)
```

**Fitur Utama**:

- ✓ CRUD periode akreditasi
- ✓ Mapping edisi akreditasi ke unit kerja (checkbox)
- ✓ Filter berdasarkan level akses
- ✓ Validasi periode dan data referensi

---

### 2.2 Halaman: `list_borangbanpt.php`

**Fungsi**: Menampilkan daftar status pengisian butir akreditasi per unit kerja

**Alur Proses**:

```
1. User membuka halaman list borang
2. Filter berdasarkan:
   - Periode Pengisian Akreditasi (dropdown)
   - Jenis Borang (dropdown)

3. Tampilkan tabel:
   - Kode Unit
   - Nama Unit
   - Jenjang
   - Status pengisian butir (label dengan warna)

4. User klik label butir → Redirect ke halaman data_pengisianborang
5. User klik icon "off" → Reset validasi borang
```

**Tabel yang Digunakan**:

- `bp_settingborang_ui` - Ambil setting borang per unit
- `bp_periodebanpt` - Ambil daftar periode
- `bp_banpt` - Ambil daftar jenis borang
- `ms_unit` - Ambil daftar unit kerja
- `bp_validasi` - Ambil status validasi borang

**Key Features**:

- ✓ Filter multi-level (periode + jenis borang)
- ✓ Tampilkan status dengan warna (BI, BT, BS, dll)
- ✓ Reset validasi per borang
- ✓ Navigasi ke halaman pengisian

---

### 2.3 Halaman: `data_pengisianborang.php`

**Fungsi**: Halaman utama untuk pengisian butir akreditasi (akan di-refactor)

**Alur Proses Saat Ini**:

```
1. User membuka halaman pengisian borang
2. Tampilkan accordion menu dengan struktur butir:
   - Pengisian Identitas
   - Dokumen Pendukung
   - Butir 1 (parent)
     - Butir 1.a (child)
       - Butir 1.a.1 (grandchild)
       - Butir 1.a.2 (grandchild)
     - Butir 1.b (child)
   - Butir 2, 3, 4, ... (parent)

3. User klik butir → Load halaman detail via AJAX (data_isibutir.php)
4. User input data → Simpan ke tabel pk_lam_1_detail, pk_lam_2_detail, dll
5. User klik "Copy Borang" → Copy data dari periode sebelumnya
6. User klik "Hapus Semua" → Hapus semua isian borang
```

**Masalah Saat Ini**:

- ✗ 50+ tabel UI (pk_lam_1_detail, pk_lam_2_detail, dll)
- ✗ 18 helper class borang (hardcode mapping)
- ✗ Duplikasi kode masif
- ✗ Sulit maintenance dan scalability
- ✗ Tidak fleksibel untuk edisi baru

**Tabel yang Digunakan**:

- `bp_periodebanpt` - Info periode
- `bp_banpt` - Info edisi borang
- `ms_unit` - Info unit kerja
- `bp_butirbanpt` - Struktur butir akreditasi
- `pk_lam_1_detail`, `pk_lam_2_detail`, ... - Data hasil input (50+ tabel)

---

## 3. Rencana Refactor untuk Aplikasi Baru (Laravel)

### 3.1 Masalah yang Akan Diselesaikan

| Masalah          | Solusi                                                    |
| ---------------- | --------------------------------------------------------- |
| 50+ tabel UI     | Gunakan 1 tabel `borang_data` (FLAT c1-c20)               |
| 18 helper class  | Gunakan 1 tabel `borang_mapping` + 1 helper class generic |
| Hardcode mapping | Mapping disimpan di database `borang_mapping`             |
| Duplikasi kode   | Logika di koding berdasarkan `tipejwbn`                   |
| Tidak scalable   | Mudah tambah edisi baru (cukup insert database)           |

### 3.2 Struktur Tabel Baru

#### Tabel: `borang_mapping`

**Fungsi**: Menyimpan konfigurasi/metadata untuk setiap butir akreditasi

```sql
CREATE TABLE borang_mapping (
    id SERIAL PRIMARY KEY,
    kodebanpt VARCHAR(7) NOT NULL,
    nobutir VARCHAR(10) NOT NULL,
    tipejwbn CHAR(2) NOT NULL,              -- TB, RB, IT, NA

    -- Label untuk semua kolom (c1-c20)
    c1_label VARCHAR(100),
    c2_label VARCHAR(100),
    c3_label VARCHAR(100),
    c4_label VARCHAR(100),
    c5_label VARCHAR(100),
    c6_label VARCHAR(100),
    c7_label VARCHAR(100),
    c8_label VARCHAR(100),
    c9_label VARCHAR(100),
    c10_label VARCHAR(100),
    c11_label VARCHAR(100),
    c12_label VARCHAR(100),
    c13_label VARCHAR(100),
    c14_label VARCHAR(100),
    c15_label VARCHAR(100),
    c16_label VARCHAR(100),
    c17_label VARCHAR(100),
    c18_label VARCHAR(100),
    c19_label VARCHAR(100),
    c20_label VARCHAR(100),

    -- Untuk tarik data (INPUT TABLE & RADIO BUTTON)
    source_query VARCHAR(4000),
    source_table VARCHAR(100),
    is_complex CHAR(1),                    -- Y/N

    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),

    FOREIGN KEY (kodebanpt, nobutir) REFERENCES bp_butirbanpt(kodebanpt, nobutir),
    UNIQUE(kodebanpt, nobutir)
);
```

**Penjelasan Kolom**:

- `kodebanpt` - Kode edisi (3A, 3B, 2025, dll)
- `nobutir` - Nomor butir (1, 1.a, 1.a.1, dll)
- `tipejwbn` - Tipe jawaban:
  - `TB` = Text Box / Text Area (input manual)
  - `RB` = Radio Button (tarik data + pilihan)
  - `IT` = Input Table (tarik data tabel)
  - `NA` = No Answer (tidak perlu diisi)
- `c1_label - c20_label` - Label untuk setiap kolom
- `source_query` - Query SQL untuk tarik data dari database eksternal
- `source_table` - Tabel sumber data
- `is_complex` - Y jika query kompleks (JOIN multiple tabel)

**Contoh Data**:

```
id | kodebanpt | nobutir | tipejwbn | c1_label      | c2_label    | c3_label | c4_label | source_query | source_table | is_complex
1  | 3A        | 1       | TB       | Deskripsi PS  | Visi Misi   | NULL     | NULL     | NULL         | NULL         | NULL
2  | 3A        | 2       | RB       | Nama Dosen    | Status      | NIDN     | Tetap    | SELECT ...   | sdm.ms_pegawai | N
3  | 3A        | 3       | IT       | Nama Dosen    | Status      | NIDN     | Jabatan  | SELECT ...   | sdm.ms_pegawai | N
4  | 3A        | 4       | NA       | NULL          | NULL        | NULL     | NULL     | NULL         | NULL         | NULL
```

---

#### Tabel: `borang_data`

**Fungsi**: Menyimpan data hasil input/tarik dari pengisian butir akreditasi

```sql
CREATE TABLE borang_data (
    id SERIAL PRIMARY KEY,
    periodebanpt VARCHAR(10) NOT NULL,
    kodeunit VARCHAR(10) NOT NULL,
    kodebanpt VARCHAR(7) NOT NULL,
    nobutir VARCHAR(10) NOT NULL,

    -- Kolom data (c1-c20) - FLAT structure
    c1 VARCHAR(500),
    c2 VARCHAR(500),
    c3 VARCHAR(500),
    c4 VARCHAR(500),
    c5 VARCHAR(500),
    c6 VARCHAR(500),
    c7 VARCHAR(500),
    c8 VARCHAR(500),
    c9 VARCHAR(500),
    c10 VARCHAR(500),
    c11 VARCHAR(500),
    c12 VARCHAR(500),
    c13 VARCHAR(500),
    c14 VARCHAR(500),
    c15 VARCHAR(500),
    c16 VARCHAR(500),
    c17 VARCHAR(500),
    c18 VARCHAR(500),
    c19 VARCHAR(500),
    c20 VARCHAR(500),

    -- Metadata
    t_pulltime TIMESTAMP,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),

    -- Foreign Key
    FOREIGN KEY (kodebanpt, nobutir) REFERENCES bp_butirbanpt(kodebanpt, nobutir),

    -- Index untuk query cepat
    UNIQUE(periodebanpt, kodeunit, kodebanpt, nobutir),
    INDEX idx_periode_unit (periodebanpt, kodeunit),
    INDEX idx_butir (kodebanpt, nobutir)
);
```

**Penjelasan Kolom**:

- `periodebanpt` - Periode akreditasi (FK)
- `kodeunit` - Kode unit kerja (FK)
- `kodebanpt` - Kode edisi borang (FK)
- `nobutir` - Nomor butir (FK)
- `c1 - c20` - Data hasil input/tarik (FLAT structure)
- `t_pulltime` - Timestamp kapan data ditarik dari eksternal
- `created_at, updated_at` - Audit trail

**Contoh Data**:

```
id | periodebanpt | kodeunit | kodebanpt | nobutir | c1                | c2           | c3    | c4       | t_pulltime
1  | 20241        | 0220100  | 3A        | 1       | Teknik Informatika | Menjadi unggul | NULL  | NULL     | NULL
2  | 20241        | 0220100  | 3A        | 2       | Budi Santoso      | Tetap        | 1234  | NULL     | 2024-01-15 10:05:00
3  | 20241        | 0220100  | 3A        | 3       | Budi Santoso      | Tetap        | 1234  | Lektor   | 2024-01-15 10:10:00
4  | 20241        | 0220100  | 3A        | 3       | Siti Nurhaliza    | Tetap        | 5678  | Asisten  | 2024-01-15 10:10:00
```

---

### 3.3 Alur Proses Baru

#### Untuk Jenis Input: TEXT BOX / TEXT AREA

```
1. Query borang_mapping WHERE nobutir='1' AND kodebanpt='3A'
   → Dapat: tipejwbn='TB', c1_label='Deskripsi PS', c2_label='Visi Misi'

2. Tampilkan form:
   - Label c1: "Deskripsi PS" → Text Box (user input)
   - Label c2: "Visi Misi" → Text Area (user input)

3. User input data → Simpan ke borang_data
   - c1 = "Teknik Informatika"
   - c2 = "Menjadi unggul"
```

---

#### Untuk Jenis Input: RADIO BUTTON

```
1. Query borang_mapping WHERE nobutir='2' AND kodebanpt='3A'
   → Dapat: tipejwbn='RB', c1_label='Nama Dosen', c2_label='Status',
            c3_label='NIDN', c4_label='Tetap', c5_label='Tidak Tetap',
            source_query='SELECT nama, nidn FROM sdm.ms_pegawai'

2. Tarik data dari database eksternal:
   - Execute source_query
   - Hasil: nama='Budi Santoso', nidn='1234'

3. Tampilkan form:
   - c1: "Budi Santoso" (tarik, read-only)
   - c2: [Radio Button] Tetap / Tidak Tetap (user pilih)
   - c3: "1234" (tarik, read-only)

4. User pilih radio → Simpan ke borang_data
   - c1 = "Budi Santoso"
   - c2 = "Tetap"
   - c3 = "1234"
```

---

#### Untuk Jenis Input: INPUT TABLE

```
1. Query borang_mapping WHERE nobutir='3' AND kodebanpt='3A'
   → Dapat: tipejwbn='IT', c1_label='Nama Dosen', c2_label='Status',
            c3_label='NIDN', c4_label='Jabatan',
            source_query='SELECT nama, status, nidn, jabatan FROM sdm.ms_pegawai'

2. Tarik data dari database eksternal:
   - Execute source_query
   - Hasil:
     * Row 1: nama='Budi Santoso', status='Tetap', nidn='1234', jabatan='Lektor'
     * Row 2: nama='Siti Nurhaliza', status='Tetap', nidn='5678', jabatan='Asisten'

3. Tampilkan tabel:
   | Nama Dosen    | Status | NIDN | Jabatan |
   |---------------|--------|------|---------|
   | Budi Santoso  | Tetap  | 1234 | Lektor  |
   | Siti Nurhaliza| Tetap  | 5678 | Asisten |

4. Simpan ke borang_data (multiple rows):
   - Row 1: c1='Budi Santoso', c2='Tetap', c3='1234', c4='Lektor'
   - Row 2: c1='Siti Nurhaliza', c2='Tetap', c3='5678', c4='Asisten'
```

---

#### Untuk Jenis Input: NO ANSWER

```
1. Query borang_mapping WHERE nobutir='4' AND kodebanpt='3A'
   → Dapat: tipejwbn='NA'

2. Jangan tampilkan form
   → Tampilkan pesan: "Butir ini tidak perlu diisi"

3. Tidak ada data yang disimpan ke borang_data
```

---

### 3.4 Logika di Koding (Laravel)

**Pseudocode untuk menampilkan form**:

```php
// 1. Query mapping
$mapping = BorangMapping::where('kodebanpt', $kodebanpt)
                         ->where('nobutir', $nobutir)
                         ->first();

// 2. Tentukan jenis input berdasarkan tipejwbn
switch ($mapping->tipejwbn) {

    case 'TB':  // TEXT BOX / TEXT AREA
        // Tampilkan form text input
        return view('borang.text_input', ['mapping' => $mapping]);

    case 'RB':  // RADIO BUTTON
        // Tarik data dari eksternal
        $data = DB::connection('external')->select($mapping->source_query);

        // Tampilkan form dengan radio button
        return view('borang.radio_button', [
            'mapping' => $mapping,
            'data' => $data
        ]);

    case 'IT':  // INPUT TABLE
        // Tarik data dari eksternal
        $data = DB::connection('external')->select($mapping->source_query);

        // Tampilkan tabel
        return view('borang.input_table', [
            'mapping' => $mapping,
            'data' => $data
        ]);

    case 'NA':  // NO ANSWER
        // Jangan tampilkan form
        return view('borang.no_answer');
}
```

---

## 4. Migrasi Data

### 4.1 Data yang Tetap Digunakan

Tabel berikut tetap digunakan dari aplikasi lama:

- `bp_butirbanpt` - Struktur butir akreditasi
- `bp_periodebanpt` - Periode akreditasi
- `bp_banpt` - Edisi borang
- `ms_unit` - Unit kerja
- `bp_settingborang_ui` - Mapping edisi ke unit

### 4.2 Tabel Lama yang Tidak Digunakan

Tabel berikut tidak akan digunakan di aplikasi baru:

- `pk_lam_1_detail`, `pk_lam_2_detail`, ... (50+ tabel)
- Semua tabel ini akan diganti dengan `borang_data`

### 4.3 Strategi Migrasi

**Opsi 1: Parallel Run (Recommended)**

```
1. Aplikasi lama tetap berjalan (gunakan tabel lama)
2. Aplikasi baru berjalan (gunakan tabel baru)
3. Setelah stabil, migrate data dari tabel lama ke tabel baru
4. Setelah verifikasi, hapus tabel lama
```

**Opsi 2: Direct Migration**

```
1. Backup database
2. Buat tabel baru (borang_mapping, borang_data)
3. Migrate data dari tabel lama ke tabel baru
4. Update aplikasi lama untuk baca dari tabel baru
5. Setelah stabil, hapus tabel lama
```

---

## 5. Implementasi di Laravel

### 5.1 Model

```php
// app/Models/BorangMapping.php
class BorangMapping extends Model {
    protected $table = 'borang_mapping';
    protected $fillable = ['kodebanpt', 'nobutir', 'tipejwbn', ...];

    public function butir() {
        return $this->belongsTo(BpButirbanpt::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
    }
}

// app/Models/BorangData.php
class BorangData extends Model {
    protected $table = 'borang_data';
    protected $fillable = ['periodebanpt', 'kodeunit', 'kodebanpt', 'nobutir', 'c1', 'c2', ...];

    public function mapping() {
        return $this->belongsTo(BorangMapping::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
    }
}
```

### 5.2 Controller

```php
// app/Http/Controllers/BorangController.php
class BorangController extends Controller {

    public function show($periodebanpt, $kodebanpt, $kodeunit, $nobutir) {
        $mapping = BorangMapping::where('kodebanpt', $kodebanpt)
                                ->where('nobutir', $nobutir)
                                ->first();

        $data = BorangData::where('periodebanpt', $periodebanpt)
                          ->where('kodeunit', $kodeunit)
                          ->where('kodebanpt', $kodebanpt)
                          ->where('nobutir', $nobutir)
                          ->first();

        return view('borang.show', ['mapping' => $mapping, 'data' => $data]);
    }

    public function store(Request $request) {
        // Simpan data ke borang_data
        BorangData::updateOrCreate(
            [
                'periodebanpt' => $request->periodebanpt,
                'kodeunit' => $request->kodeunit,
                'kodebanpt' => $request->kodebanpt,
                'nobutir' => $request->nobutir
            ],
            [
                'c1' => $request->c1,
                'c2' => $request->c2,
                'c3' => $request->c3,
                // ... c4-c20
                't_pulltime' => now()
            ]
        );
    }
}
```

### 5.3 View

```blade
<!-- resources/views/borang/show.blade.php -->
@switch($mapping->tipejwbn)
    @case('TB')
        @include('borang.types.text_input')
        @break

    @case('RB')
        @include('borang.types.radio_button')
        @break

    @case('IT')
        @include('borang.types.input_table')
        @break

    @case('NA')
        @include('borang.types.no_answer')
        @break
@endswitch
```

---

## 6. Keuntungan Refactor

| Aspek                 | Sebelum                | Sesudah         |
| --------------------- | ---------------------- | --------------- |
| **Jumlah Tabel UI**   | 50+ tabel              | 1 tabel         |
| **Helper Class**      | 18 file                | 1 file          |
| **Mapping**           | Hardcode di koding     | Database        |
| **Maintenance**       | Sulit (18 file)        | Mudah (2 tabel) |
| **Scalability**       | Rendah                 | Tinggi          |
| **Tambah Edisi Baru** | Buat helper class baru | Insert database |
| **Duplikasi Kode**    | Masif                  | Minimal         |
| **Performa**          | Baik                   | Baik (sama)     |

---

## 7. Timeline Implementasi

| Phase     | Aktivitas                       | Durasi        |
| --------- | ------------------------------- | ------------- |
| 1         | Analisis & Design               | 1 minggu      |
| 2         | Setup Laravel & Database        | 1 minggu      |
| 3         | Implementasi Model & Controller | 2 minggu      |
| 4         | Implementasi View & Form        | 2 minggu      |
| 5         | Testing & QA                    | 2 minggu      |
| 6         | Migrasi Data                    | 1 minggu      |
| 7         | Deployment & Monitoring         | 1 minggu      |
| **Total** |                                 | **10 minggu** |

---

## 8. Catatan Penting

### 8.1 Database Connection

Aplikasi Laravel perlu connect ke 2 database:

- **Database Utama** (mutu) - Untuk tabel existing
- **Database Eksternal** (akademik/pegawai) - Untuk tarik data

```php
// config/database.php
'connections' => [
    'mutu' => [...],           // Database utama
    'external' => [...]        // Database eksternal
]
```

### 8.2 Backward Compatibility

Aplikasi lama tetap berjalan dengan tabel lama. Migrasi data dilakukan secara bertahap.

### 8.3 Testing

Perlu testing untuk:

- ✓ Tarik data dari database eksternal
- ✓ Mapping kolom ke form
- ✓ Simpan data ke borang_data
- ✓ Validasi data
- ✓ Copy data dari periode sebelumnya
- ✓ Hapus data

---

## 9. Referensi

### Tabel Existing

- `bp_butirbanpt` - Struktur butir akreditasi
- `bp_periodebanpt` - Periode akreditasi
- `bp_banpt` - Edisi borang
- `ms_unit` - Unit kerja
- `bp_settingborang_ui` - Mapping edisi ke unit

### Halaman Existing (PHP)

- `data_periodebanpt.php` - Kelola periode & mapping edisi
- `list_borangbanpt.php` - List status pengisian borang
- `data_pengisianborang.php` - Halaman pengisian borang (akan di-refactor)

### Database Eksternal

- `sdm.ms_pegawai` - Data pegawai/dosen
- `akademik.ms_matakuliah` - Data mata kuliah
- `akademik.ms_kalender` - Kalender akademik

---

**Dokumen ini dibuat untuk keperluan implementasi sistem borang akreditasi di aplikasi Laravel baru.**

**Versi**: 1.0
**Tanggal**: 2024
**Status**: Draft
