# Fitur Hak Akses Menu

## Deskripsi

Fitur untuk mengelola hak akses role terhadap menu dalam sistem. Administrator dapat mengatur permission matrix untuk setiap role pada setiap menu yang ada di modul tertentu.

## URL

`http://127.0.0.1:8000/admin/akses-menu/hak-akses`

## Tabel Database

### Tabel Utama

- `gate.sc_menu` - Daftar menu (tree structure)
- `gate.sc_menurole` - Mapping hak akses role ke menu
- `gate.sc_menuakses` - Hak akses tambahan (custom) per menu
- `gate.sc_modul` - Untuk filter modul
- `gate.sc_role` - Untuk filter role

## Fitur Utama

### 1. Filter Ganda

- **Modul**: Dropdown untuk memilih modul (required)
- **Role**: Dropdown untuk memilih role (required)
- Kedua filter harus dipilih untuk menampilkan data

### 2. Tree Menu

- Hierarki menu dengan expand/collapse
- Visual indentasi per level
- Expand state dipertahankan saat save/refresh

### 3. Jenis Hak Akses

#### Hak Akses Dasar (Internal - Key 'I')

- **Read** - Akses baca/view
- **Insert** - Akses tambah data
- **Update** - Akses edit data
- **Delete** - Akses hapus data

Disimpan di kolom: `caninsert`, `canupdate`, `candelete` di tabel `sc_menurole`

#### Hak Akses Custom (External - Key 'E')

- Dari tabel `sc_menuakses`
- Kode akses 1 karakter (A-Z)
- Nama akses custom (misal: "Approve", "Verify", "Print", dll)
- Disimpan di kolom: `aksesmenu` (string kode, misal: "APV" = Approve, Print, Verify)

### 4. Checkbox Management

- **Individual checkbox**: Centang per hak akses
- **Select All**: Centang semua hak akses dasar (read/insert/update/delete) sekaligus
- **Log changes**: Hanya checkbox yang diubah yang dikirim ke server

### 5. Smart Save

Hanya menyimpan perubahan yang terjadi:

- JavaScript mencatat checkbox yang diklik
- Format: `idmenu_kodeakses_value` (misal: `5_read_1`, `5_insert_0`)
- Dikirim sebagai string pipe-separated: `5_read_1|5_insert_0|7_update_1`

## API Endpoints

### 1. Get Modul List

```
GET /api/admin/hak-akses/modul-list
```

Response:

```json
{
  "success": true,
  "data": [
    {
      "kodemodul": "ADMIN",
      "namamodul": "Administrasi"
    }
  ]
}
```

### 2. Get Role List

```
GET /api/admin/hak-akses/role-list
```

Response:

```json
{
  "success": true,
  "data": [
    {
      "koderole": "ADM",
      "namarole": "Administrator"
    }
  ]
}
```

### 3. Get Menu Access

```
GET /api/admin/hak-akses/menu-access?kodemodul=ADMIN&koderole=ADM
```

Response:

```json
{
  "success": true,
  "data": {
    "menus": [
      {
        "idmenu": 1,
        "namamenu": "Dashboard",
        "access": {
          "read": true,
          "insert": false,
          "update": false,
          "delete": false,
          "custom": "A"
        },
        "customAccessList": [
          {
            "kodeakses": "A",
            "namaakses": "Approve"
          }
        ],
        "children": []
      }
    ]
  }
}
```

### 4. Save Access

```
POST /api/admin/hak-akses/save
```

Request:

```json
{
  "koderole": "ADM",
  "changes": "5_read_1|5_insert_0|7_update_1"
}
```

Response:

```json
{
  "success": true,
  "message": "Hak akses berhasil disimpan"
}
```

## Logika Penyimpanan

Untuk setiap perubahan:

1. Cek apakah record role-menu sudah ada
2. Jika belum ada → INSERT ke `sc_menurole`
3. Jika sudah ada → UPDATE `sc_menurole`
4. Jika semua hak akses kosong → DELETE record

### Hak Akses Dasar

- Simpan ke kolom: `caninsert`, `canupdate`, `candelete`

### Hak Akses Custom

- Simpan ke kolom: `aksesmenu` (string kode)
- Misal: "APV" = 3 hak akses custom dengan kode A, P, V

## Alur Kerja

1. Pilih Modul & Role → load tree menu + hak akses existing
2. Centang/Uncheck checkbox hak akses
3. Klik Simpan → hanya perubahan yang disimpan
4. Auto-refresh setelah sukses

## Catatan Khusus

- **Optimized save**: Hanya kirim perubahan, bukan semua checkbox
- **Select All**: Hanya untuk 4 hak akses dasar (hardcoded: read, insert, update, delete)
- **Hak akses custom**: Dinamis sesuai definisi di `sc_menuakses`
- **Cascade logic**: Jika parent tidak punya akses, child juga tidak bisa diakses (handled di aplikasi)
- **Empty record cleanup**: Jika semua hak akses dilepas, record dihapus dari `sc_menurole`

## Files

### Backend

- Controller: `app/Http/Controllers/Api/AdminHakAksesController.php`
- Routes: `routes/api.php` (prefix: `/api/admin/hak-akses`)

### Frontend

- View: `resources/js/views/admin/AdminHakAkses.vue`
- Router: `resources/js/router/index.js` (path: `/admin/akses-menu/hak-akses`)
