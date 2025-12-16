# API: Menambahkan Butir ke Periode Akreditasi

Dokumentasi untuk fitur menambahkan butir akreditasi ke periode akreditasi tertentu.

## Endpoints

### 1. Menambahkan Butir Tunggal

**Endpoint:** `POST /api/periode-akreditasi/{id}/add-butir`

**Deskripsi:** Menambahkan satu butir akreditasi baru ke periode akreditasi tertentu.

**Headers:**

```
Authorization: Bearer {token}
Content-Type: application/json
```

**Path Parameters:**

- `id` (required): ID periode akreditasi

**Request Body:**

```json
{
  "kode": "1.1",
  "nama": "Visi, Misi, Tujuan, dan Strategi",
  "deskripsi": "Deskripsi lengkap butir akreditasi",
  "instrumen": "BANPT 4.0",
  "kategori": "Tata Pamong",
  "bobot": 5.5,
  "parent_id": null,
  "urutan": 1,
  "is_mandatory": true,
  "metadata": {
    "custom_field": "value"
  }
}
```

**Field Validations:**

- `kode` (required): String, max 50 karakter
- `nama` (required): String, max 255 karakter
- `deskripsi` (optional): String
- `instrumen` (optional): String, max 50 karakter (akan menggunakan instrumen dari periode jika tidak diisi)
- `kategori` (optional): String, max 100 karakter
- `bobot` (optional): Numeric, min 0, max 100
- `parent_id` (optional): Integer, harus ada di tabel butir_akreditasis dan berada di periode yang sama
- `urutan` (optional): Integer, min 1 (akan auto-generate jika tidak diisi)
- `is_mandatory` (optional): Boolean (default: true)
- `metadata` (optional): Array/Object

**Success Response (201 Created):**

```json
{
  "success": true,
  "message": "Butir berhasil ditambahkan ke periode",
  "data": {
    "id": 123,
    "kode": "1.1",
    "nama": "Visi, Misi, Tujuan, dan Strategi",
    "deskripsi": "Deskripsi lengkap butir akreditasi",
    "instrumen": "BANPT 4.0",
    "periode_akreditasi_id": 5,
    "template_id": null,
    "kategori": "Tata Pamong",
    "bobot": 5.5,
    "parent_id": null,
    "urutan": 1,
    "is_mandatory": true,
    "metadata": {
      "custom_field": "value"
    },
    "created_at": "2025-12-16T10:30:00.000000Z",
    "updated_at": "2025-12-16T10:30:00.000000Z"
  }
}
```

**Error Response (422 Unprocessable Entity):**

```json
{
  "success": false,
  "message": "Gagal menambahkan butir ke periode",
  "error": "Parent Butir harus berada di periode yang sama"
}
```

**Error Response (404 Not Found):**

```json
{
  "success": false,
  "message": "Gagal menambahkan butir ke periode",
  "error": "No query results for model [App\\Models\\PeriodeAkreditasi] 999"
}
```

---

### 2. Menambahkan Multiple Butir

**Endpoint:** `POST /api/periode-akreditasi/{id}/add-multiple-butir`

**Deskripsi:** Menambahkan beberapa butir akreditasi sekaligus ke periode akreditasi tertentu.

**Headers:**

```
Authorization: Bearer {token}
Content-Type: application/json
```

**Path Parameters:**

- `id` (required): ID periode akreditasi

**Request Body:**

```json
{
  "butirs": [
    {
      "kode": "1.1",
      "nama": "Visi, Misi, Tujuan, dan Strategi",
      "deskripsi": "Deskripsi butir 1.1",
      "kategori": "Tata Pamong",
      "bobot": 5.5,
      "urutan": 1,
      "is_mandatory": true
    },
    {
      "kode": "1.2",
      "nama": "Tata Pamong, Kepemimpinan, dan Sistem Pengelolaan",
      "deskripsi": "Deskripsi butir 1.2",
      "kategori": "Tata Pamong",
      "bobot": 6.0,
      "urutan": 2,
      "is_mandatory": true
    },
    {
      "kode": "1.1.1",
      "nama": "Sub Butir Visi",
      "deskripsi": "Deskripsi sub butir",
      "kategori": "Tata Pamong",
      "bobot": 2.0,
      "parent_id": null,
      "urutan": 1,
      "is_mandatory": false
    }
  ]
}
```

**Field Validations:**

- `butirs` (required): Array, minimal 1 item
- Setiap item dalam array mengikuti validasi yang sama dengan endpoint add-butir tunggal

**Success Response (201 Created):**

```json
{
    "success": true,
    "message": "Butir berhasil ditambahkan ke periode",
    "data": {
        "created_count": 3,
        "butirs": [
            {
                "id": 123,
                "kode": "1.1",
                "nama": "Visi, Misi, Tujuan, dan Strategi",
                "periode_akreditasi_id": 5,
                ...
            },
            {
                "id": 124,
                "kode": "1.2",
                "nama": "Tata Pamong, Kepemimpinan, dan Sistem Pengelolaan",
                "periode_akreditasi_id": 5,
                ...
            },
            {
                "id": 125,
                "kode": "1.1.1",
                "nama": "Sub Butir Visi",
                "periode_akreditasi_id": 5,
                ...
            }
        ]
    }
}
```

**Error Response (422 Unprocessable Entity):**

```json
{
  "success": false,
  "message": "Gagal menambahkan butir ke periode",
  "error": "The butirs field is required."
}
```

---

## Fitur Utama

### 1. Auto-Generate Urutan

Jika field `urutan` tidak diisi, sistem akan otomatis menentukan urutan berdasarkan butir terakhir di periode tersebut (dengan parent yang sama).

### 2. Validasi Parent

- Parent butir harus berada di periode yang sama
- Parent butir harus memiliki instrumen yang sama
- Sistem mencegah circular reference

### 3. Instrumen dari Periode

Jika field `instrumen` tidak diisi, sistem akan menggunakan instrumen dari periode akreditasi.

### 4. Default Values

- `is_mandatory`: default `true` jika tidak diisi
- `urutan`: auto-generate jika tidak diisi

---

## Contoh Penggunaan

### Contoh 1: Menambahkan Butir Parent

```bash
curl -X POST http://localhost:8000/api/periode-akreditasi/5/add-butir \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "kode": "1",
    "nama": "Tata Pamong, Tata Kelola, dan Kerjasama",
    "kategori": "Tata Pamong",
    "bobot": 18.0,
    "is_mandatory": true
  }'
```

### Contoh 2: Menambahkan Butir Child

```bash
curl -X POST http://localhost:8000/api/periode-akreditasi/5/add-butir \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "kode": "1.1",
    "nama": "Visi, Misi, Tujuan, dan Strategi",
    "parent_id": 100,
    "kategori": "Tata Pamong",
    "bobot": 5.5,
    "is_mandatory": true
  }'
```

### Contoh 3: Menambahkan Multiple Butir

```bash
curl -X POST http://localhost:8000/api/periode-akreditasi/5/add-multiple-butir \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "butirs": [
        {
            "kode": "2",
            "nama": "Mahasiswa",
            "kategori": "Mahasiswa",
            "bobot": 15.0
        },
        {
            "kode": "3",
            "nama": "Sumber Daya Manusia",
            "kategori": "SDM",
            "bobot": 20.0
        }
    ]
  }'
```

---

## Perbedaan dengan Fitur Copy

| Fitur                 | Add Butir                | Copy dari Template          | Copy dari Periode          |
| --------------------- | ------------------------ | --------------------------- | -------------------------- |
| **Endpoint**          | `/add-butir`             | `/copy-butir-from-template` | `/copy-butir-from-periode` |
| **Jumlah Butir**      | 1 atau beberapa (manual) | Semua butir template        | Semua butir periode        |
| **Sumber Data**       | Input manual             | Template butir              | Periode lain               |
| **Validasi Existing** | Tidak ada                | Cek periode kosong          | Cek periode kosong         |
| **Use Case**          | Tambah butir custom      | Setup awal periode          | Duplikasi periode          |

---

## Error Handling

### Common Errors

1. **Periode tidak ditemukan**

   ```json
   {
     "success": false,
     "message": "Gagal menambahkan butir ke periode",
     "error": "No query results for model [App\\Models\\PeriodeAkreditasi] 999"
   }
   ```

2. **Parent tidak di periode yang sama**

   ```json
   {
     "success": false,
     "message": "Gagal menambahkan butir ke periode",
     "error": "Parent Butir harus berada di periode yang sama"
   }
   ```

3. **Parent tidak ditemukan**

   ```json
   {
     "success": false,
     "message": "Gagal menambahkan butir ke periode",
     "error": "Parent Butir tidak ditemukan"
   }
   ```

4. **Instrumen tidak cocok**

   ```json
   {
     "success": false,
     "message": "Gagal menambahkan butir ke periode",
     "error": "Parent Butir harus memiliki instrumen yang sama"
   }
   ```

5. **Validation error**
   ```json
   {
     "message": "The kode field is required. (and 1 more error)",
     "errors": {
       "kode": ["The kode field is required."],
       "nama": ["The nama field is required."]
     }
   }
   ```

---

## Testing

### Test dengan Postman

1. Import collection dari `docs/postman_collection.json`
2. Set environment variable `token` dengan token dari login
3. Set environment variable `periode_id` dengan ID periode yang valid
4. Jalankan request "Add Butir to Periode"

### Test dengan cURL

```bash
# Login dulu
TOKEN=$(curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password123"}' \
  | jq -r '.data.token')

# Add butir
curl -X POST http://localhost:8000/api/periode-akreditasi/5/add-butir \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "kode": "TEST-1",
    "nama": "Test Butir",
    "kategori": "Testing"
  }'
```

---

## Notes

- Fitur ini berbeda dengan copy butir dari template/periode lain
- Cocok untuk menambahkan butir custom yang tidak ada di template
- Mendukung hierarki parent-child
- Auto-generate urutan untuk kemudahan
- Validasi ketat untuk menjaga integritas data
