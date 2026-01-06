# ANALISIS DETAIL HALAMAN: `data_pengisianborang.php`

## 1. TUJUAN HALAMAN

Halaman utama untuk pengisian butir akreditasi BAN-PT. User dapat:

- Melihat struktur butir akreditasi dalam accordion menu
- Mengisi data untuk setiap butir
- Copy data dari periode sebelumnya
- Menghapus data pengisian

---

## 2. TABEL DATABASE YANG DIGUNAKAN

| Tabel                 | Fungsi                    | Keterangan                                  |
| --------------------- | ------------------------- | ------------------------------------------- |
| `bp_periodebanpt`     | Info periode akreditasi   | Ambil nama periode, tanggal awal/akhir      |
| `bp_banpt`            | Info edisi borang         | Ambil nama edisi, program, jenis buku       |
| `ms_unit`             | Info unit kerja           | Ambil nama unit, level, kurikulum           |
| `bp_butirbanpt`       | Struktur butir akreditasi | Ambil daftar butir level 1-4 (parent-child) |
| `bp_settingborang_ui` | Mapping edisi ke unit     | Cek apakah edisi sudah di-assign ke unit    |
| `bp_sethakakses`      | Hak akses per role        | Tentukan akses pengisi/finalisasi/validasi  |
| `bp_levelakses`       | Level akses               | Referensi level (PT, D3, S1, S2, S3)        |
| `bp_validasi`         | Status validasi borang    | Cek apakah borang sudah divalidasi          |
| `bp_logvalidasi`      | Log validasi              | Audit trail validasi                        |
| `gate.sc_role`        | Daftar role               | Referensi role user                         |
| `gate.ms_unit`        | Unit dari gate database   | Ambil info unit (infoleft, inforight)       |

**Tabel Data Pengisian** (50+ tabel):

- `pk_lam_1_detail`, `pk_lam_2_detail`, `pk_lam_3a_detail`, `pk_lam_3b_detail`, dll
- Setiap edisi borang punya tabel sendiri untuk menyimpan data hasil input

---

## 3. FITUR UTAMA HALAMAN

### A. Tampilan Informasi Borang

```
Periode Akreditasi: [nama periode]
Edisi Akreditasi: [nama edisi] : Edisi [tanggal]
Periode Pengisian Butir: [tgl awal] s/d [tgl akhir]
Unit Kerja: [nama unit]
```

### B. Accordion Menu Struktur Butir

Menampilkan struktur hierarki butir dalam accordion:

- **Level 1**: Pengisian Identitas, Dokumen Pendukung, Butir 1, Butir 2, ...
- **Level 2**: Sub-butir (1.a, 1.b, 2.a, 2.b, ...)
- **Level 3**: Detail butir (1.a.1, 1.a.2, 1.a.3, ...)
- **Level 4**: Sub-detail butir (jika ada)

**Query untuk setiap level**:

```php
$rs1 = getRowButir1($conn, $r_kodebanpt, $rolekhusus);  // Level 1
$rs2 = getRowButir2($conn, $r_kodebanpt, $rolekhusus);  // Level 2
$rs3 = getRowButir3($conn, $r_kodebanpt, $rolekhusus);  // Level 3
$rs4 = getRowButir4($conn, $r_kodebanpt, $rolekhusus);  // Level 4
```

### C. Filter Berdasarkan Role

Halaman memiliki logika khusus untuk menampilkan butir berdasarkan role user:

| Role                | Butir yang Ditampilkan                               |
| ------------------- | ---------------------------------------------------- |
| KPM / R             | Semua butir                                          |
| KEU                 | 1.a.3, 4.a, 4.b, 1, 4                                |
| WR1                 | 5.a.1, 5.c.1, 5.c.2, 5                               |
| WR2                 | 3.c.1, 3.c.2, 3, 5, 5.f, 5.g, 5.h.1-4                |
| WR3                 | 2.a, 2, 5.b.1, 5.b.2, 5.d, 5.d.1-2, 5.e, 5.e.1-2, 5  |
| WR4                 | A.1, A.2, 2.b, 2                                     |
| APT (khusus)        | Berbeda per username (bpsdm, marketing, bkerma, dll) |
| Program D3/S1/S2/S3 | Filter butir sesuai program                          |

### D. Tombol Aksi

- **Daftar**: Kembali ke halaman list borang
- **Hapus Semua**: Hapus semua data pengisian borang
- **Hapus Borang**: Hapus data pengisian borang tertentu
- **Copy Borang**: Copy data dari periode sebelumnya
- **Refresh**: Refresh halaman

### E. Konten Dinamis (AJAX)

Ketika user klik butir di accordion, halaman load konten dari `data_isibutir.php` via AJAX:

```javascript
$("#contents").divpost({ page: "data_isibutir", sent: "key=...&subkey=..." });
```

---

## 4. ALUR PROSES HALAMAN

```
1. User membuka halaman dengan parameter:
   - key = periodebanpt|kodebanpt|kodeunit

2. Halaman melakukan:
   a. Cek hak akses (insert, update, delete, other)
   b. Ambil info borang dari bp_banpt
   c. Ambil info unit dari ms_unit
   d. Ambil info periode dari bp_periodebanpt
   e. Ambil struktur butir dari bp_butirbanpt (4 level)
   f. Filter butir berdasarkan role user
   g. Cek apakah borang sudah di-copy dari periode lalu

3. Tampilkan:
   a. Info borang (periode, edisi, unit)
   b. Accordion menu dengan struktur butir
   c. Tombol aksi (copy, hapus, refresh)

4. User interaksi:
   a. Klik butir → Load halaman detail via AJAX
   b. Klik "Copy Borang" → Copy data dari periode sebelumnya
   c. Klik "Hapus Semua" → Hapus semua data
   d. Klik "Hapus Borang" → Hapus data borang tertentu
   e. Klik "Refresh" → Refresh halaman
```

---

## 5. AKSI YANG DAPAT DILAKUKAN

### A. Copy Borang (`actp='copy'`)

```php
$r_act = 'copy';
$r_periodebanptlalu = $_POST['periodebanpt'];  // Periode sebelumnya

// Proses:
// 1. Ambil data dari tabel pk_lam_*_detail periode lalu
// 2. Copy ke tabel pk_lam_*_detail periode sekarang
// 3. Update bp_settingborang_ui.periodebanptcopy
// 4. Log ke bp_logvalidasi
```

### B. Hapus Semua Borang (`actp='deleteall'`)

```php
$r_act = 'deleteall';

// Proses:
// 1. Hapus semua data dari tabel pk_lam_*_detail
// 2. Hapus dari bp_settingborang_ui
// 3. Hapus dari bp_validasi
// 4. Log ke bp_logvalidasi
```

### C. Hapus Borang Tertentu (`actp='deleteborang'`)

```php
$r_act = 'deleteborang';

// Proses:
// 1. Hapus data dari tabel pk_lam_*_detail untuk butir tertentu
// 2. Log ke bp_logvalidasi
```

### D. Refresh (`actp='refresh'`)

```php
$r_act = 'refresh';

// Proses:
// 1. Refresh list borang (reload halaman list)
```

---

## 6. VARIABEL PENTING

| Variabel          | Nilai                             | Keterangan                           |
| ----------------- | --------------------------------- | ------------------------------------ |
| `$r_key`          | periodebanpt\|kodebanpt\|kodeunit | Composite key                        |
| `$r_periodebanpt` | 20241                             | Periode akreditasi                   |
| `$r_kodebanpt`    | 3A                                | Kode edisi borang                    |
| `$r_kodeunit`     | 0220100                           | Kode unit kerja                      |
| `$c_insert`       | true/false                        | Hak insert                           |
| `$c_update`       | true/false                        | Hak update                           |
| `$c_delete`       | true/false                        | Hak delete                           |
| `$c_edit`         | true/false                        | Hak edit (insert OR update)          |
| `$rolekhusus`     | SQL WHERE clause                  | Filter butir per role                |
| `$banpt`          | Array                             | Info edisi borang                    |
| `$row`            | Array                             | Info borang dari bp_settingborang_ui |
| `$periodecopy`    | String                            | Nama periode yang di-copy            |

---

## 7. STRUKTUR ACCORDION MENU

```
Pengisian Identitas
├── Identitas
│   └── Link ke data_identitasps

Dokumen Pendukung
└── Link ke list_dokumenban

Butir 1 (Level 1)
├── Butir 1.a (Level 2)
│   ├── Butir 1.a.1 (Level 3)
│   ├── Butir 1.a.2 (Level 3)
│   └── Butir 1.a.3 (Level 3)
├── Butir 1.b (Level 2)
│   ├── Butir 1.b.1 (Level 3)
│   └── Butir 1.b.2 (Level 3)
└── Butir 1.c (Level 2)

Butir 2 (Level 1)
├── Butir 2.a (Level 2)
├── Butir 2.b (Level 2)
└── Butir 2.c (Level 2)

... (Butir 3, 4, 5, dst)
```

---

## 8. JAVASCRIPT FUNCTIONS

| Function             | Fungsi                                |
| -------------------- | ------------------------------------- |
| `goLink(list, post)` | Load halaman via AJAX                 |
| `goRefreshBorang()`  | Refresh halaman                       |
| `goDeleteAll()`      | Hapus semua data (dengan konfirmasi)  |
| `goDeleteBorang()`   | Hapus data borang (dengan konfirmasi) |
| `chooseMenu(e)`      | Highlight menu yang dipilih           |
| `goCopy()`           | Copy data dari periode sebelumnya     |
| `scrollNothing()`    | Dummy function untuk accordion        |

---

## 9. KONDISI KHUSUS

### A. Filter Butir Berdasarkan Kurikulum

```php
if($dataunit['kurikulum'] == 'K' and $banpt['kodejenisbuku'] == '3A'
   and $banpt['program'] == 'PN' and substr($rowb['nobutir'],0,4) == '5.1.'
   and substr($rowb['nobutir'],6,1) == 'B')
    continue;  // Skip butir ini
```

### B. Filter Butir Berdasarkan Program

- **D3**: Exclude butir 2.b, 3.b.4.1, 3.b.5, 6.a, 6.b, 8.f.1.1, dll
- **S1**: Exclude butir 3.a.5, 3.b.4.2, 3.b.6, 6.b, 8.f.1.2, dll
- **S2**: Exclude butir 3.a.5, 3.b.4.2, 3.b.6, 7, 7.1, 8.b.2, dll
- **S3**: Exclude butir 3.a.5, 3.b.4.2, 3.b.6, 7, 7.1, 8.b.2, 8.d.1-2, dll

### C. Cek Apakah Borang Sudah Di-Copy

```php
$periodecopy = iscopyBorang($conn, $r_key);
// Jika ada, tampilkan pesan: "Borang ini sudah dilakukan peng-copy-an dari periode [nama periode]"
```

---

## 10. KEAMANAN & VALIDASI

- ✓ Cek akses halaman (`defined('__VALID_ENTRANCE')`)
- ✓ Cek hak akses user (insert, update, delete)
- ✓ Validasi parameter `$r_key` (remove special characters)
- ✓ Validasi role user sebelum menampilkan butir
- ✓ Konfirmasi sebelum hapus data
- ✓ Log semua aksi ke `bp_logvalidasi`

---

## 11. DEPENDENCY EKSTERNAL

**File yang di-include**:

- `Route::getModelPath('banpt')` → Model mBANPT
- `Route::getModelPath('unit')` → Model mUnit
- `Route::getUIPath('combo')` → UI helper untuk dropdown
- `Route::getUIPath('form')` → UI helper untuk form

**Library JavaScript**:

- jQuery
- jQuery UI (accordion)
- Tooltipster (tooltip)
- TinyMCE (text editor)
- Calendar (date picker)

---

## 12. PERFORMA & OPTIMASI

### Query yang Berat

- `getRowButir1/2/3/4()` - Query 4 kali untuk ambil struktur butir
- Bisa di-optimize dengan 1 query JOIN

### Rekomendasi Optimasi

- Cache struktur butir (jarang berubah)
- Lazy load accordion (load saat dibuka)
- Pagination untuk butir yang banyak

---

## 13. METHOD MODEL YANG DIGUNAKAN

### Dari Model `mBANPT`

| Method               | Parameter                                         | Return     | Fungsi                                          |
| -------------------- | ------------------------------------------------- | ---------- | ----------------------------------------------- |
| `getDataBANPT()`     | $conn, $r_kodebanpt                               | Array      | Ambil info edisi borang                         |
| `getRowButir1()`     | $conn, $r_kodebanpt, $rolekhusus                  | ResultSet  | Ambil butir level 1                             |
| `getRowButir2()`     | $conn, $r_kodebanpt, $rolekhusus                  | ResultSet  | Ambil butir level 2                             |
| `getRowButir3()`     | $conn, $r_kodebanpt, $rolekhusus                  | ResultSet  | Ambil butir level 3                             |
| `getRowButir4()`     | $conn, $r_kodebanpt, $rolekhusus                  | ResultSet  | Ambil butir level 4                             |
| `getCPeriodeBANPT()` | $conn, $r_periodebanpt                            | Array      | Ambil daftar periode (exclude periode sekarang) |
| `copyBorang()`       | $conn, $r_key, $r_periodebanptlalu                | Error code | Copy data dari periode lalu                     |
| `deleteAllBorang()`  | $conn, $r_key                                     | Error code | Hapus semua data borang                         |
| `deleteBorang()`     | $conn, $r_key                                     | Error code | Hapus data borang tertentu                      |
| `iscopyBorang()`     | $conn, $r_key                                     | String     | Cek apakah borang sudah di-copy                 |
| `infoBorang()`       | $conn, $r_key                                     | Array      | Ambil info borang lengkap                       |
| `getAksesBorang()`   | $conn, $r_periodebanpt, $kodejenisbuku, $koderole | Array      | Ambil hak akses per role                        |

### Dari Model `mUnit`

| Method          | Parameter          | Return | Fungsi          |
| --------------- | ------------------ | ------ | --------------- |
| `getNamaUnit()` | $conn, $r_kodeunit | Array  | Ambil nama unit |

---

## 14. FLOW DIAGRAM

```
┌─────────────────────────────────────────────────────────────┐
│ User membuka halaman data_pengisianborang.php               │
│ Parameter: key=periodebanpt|kodebanpt|kodeunit              │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 1. Validasi & Cek Akses                                     │
│    - Cek __VALID_ENTRANCE                                   │
│    - Ambil hak akses (insert, update, delete)               │
│    - Parse parameter $r_key                                 │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 2. Ambil Data Referensi                                     │
│    - getDataBANPT() → Info edisi                             │
│    - getNamaUnit() → Info unit                               │
│    - infoBorang() → Info borang lengkap                      │
│    - getAksesBorang() → Hak akses per role                   │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 3. Tentukan Filter Butir Berdasarkan Role                   │
│    - Buat SQL WHERE clause ($rolekhusus)                    │
│    - Filter berdasarkan program (D3/S1/S2/S3)               │
│    - Filter berdasarkan kurikulum (K/I)                     │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 4. Ambil Struktur Butir (4 Level)                           │
│    - getRowButir1() → Level 1 (parent)                      │
│    - getRowButir2() → Level 2 (child)                       │
│    - getRowButir3() → Level 3 (detail)                      │
│    - getRowButir4() → Level 4 (sub-detail)                  │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 5. Proses Aksi (jika ada POST)                              │
│    - copy: copyBorang()                                     │
│    - deleteall: deleteAllBorang()                           │
│    - deleteborang: deleteBorang()                           │
│    - refresh: Modul::refreshList()                          │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│ 6. Render Halaman                                           │
│    - Tampilkan info borang                                  │
│    - Render accordion menu dengan struktur butir            │
│    - Tampilkan tombol aksi                                  │
│    - Load konten via AJAX saat user klik butir              │
└─────────────────────────────────────────────────────────────┘
```

---

## 15. CATATAN IMPLEMENTASI UNTUK APLIKASI BARU

### Tabel Baru yang Diperlukan

Untuk menggantikan 50+ tabel UI, gunakan:

1. **`borang_mapping`** - Konfigurasi metadata butir

   - Menyimpan label kolom, tipe jawaban, query sumber data
   - Menghilangkan kebutuhan 18 helper class

2. **`borang_data`** - Data hasil input/tarik
   - Struktur FLAT dengan kolom c1-c20
   - Menggantikan 50+ tabel pk*lam*\*\_detail

### Keuntungan Refactor

| Aspek           | Sebelum         | Sesudah         |
| --------------- | --------------- | --------------- |
| Jumlah Tabel UI | 50+ tabel       | 1 tabel         |
| Helper Class    | 18 file         | 1 file          |
| Mapping         | Hardcode        | Database        |
| Maintenance     | Sulit           | Mudah           |
| Scalability     | Rendah          | Tinggi          |
| Tambah Edisi    | Buat class baru | Insert database |

### Logika Rendering Form

```php
// Pseudocode untuk menampilkan form berdasarkan tipe jawaban
$mapping = BorangMapping::where('kodebanpt', $kodebanpt)
                         ->where('nobutir', $nobutir)
                         ->first();

switch ($mapping->tipejwbn) {
    case 'TB':  // Text Box / Text Area
        return view('borang.text_input', ['mapping' => $mapping]);

    case 'RB':  // Radio Button
        $data = DB::select($mapping->source_query);
        return view('borang.radio_button', ['mapping' => $mapping, 'data' => $data]);

    case 'IT':  // Input Table
        $data = DB::select($mapping->source_query);
        return view('borang.input_table', ['mapping' => $mapping, 'data' => $data]);

    case 'NA':  // No Answer
        return view('borang.no_answer');
}
```

---

**Dokumen ini dibuat untuk keperluan analisis dan refactor halaman pengisian borang akreditasi.**

**Versi**: 1.0
**Tanggal**: 2024
**Status**: Selesai
