# Quick Reference: Add Butir to Periode

Referensi cepat untuk menambahkan butir ke periode akreditasi.

---

## 🚀 Quick Start

### 1. Add Single Butir

```bash
POST /api/periode-akreditasi/{id}/add-butir
```

**Minimal Request:**

```json
{
  "kode": "1.1",
  "nama": "Nama Butir"
}
```

**Full Request:**

```json
{
  "kode": "1.1",
  "nama": "Nama Butir",
  "deskripsi": "Deskripsi lengkap",
  "instrumen": "BANPT 4.0",
  "kategori": "Tata Pamong",
  "bobot": 5.5,
  "parent_id": 100,
  "urutan": 1,
  "is_mandatory": true,
  "metadata": {}
}
```

### 2. Add Multiple Butir

```bash
POST /api/periode-akreditasi/{id}/add-multiple-butir
```

**Request:**

```json
{
  "butirs": [
    { "kode": "1", "nama": "Butir 1" },
    { "kode": "2", "nama": "Butir 2" }
  ]
}
```

---

## 📋 Field Reference

| Field          | Required | Type    | Default      | Notes                     |
| -------------- | -------- | ------- | ------------ | ------------------------- |
| `kode`         | ✅ Yes   | string  | -            | Max 50 chars              |
| `nama`         | ✅ Yes   | string  | -            | Max 255 chars             |
| `deskripsi`    | ❌ No    | string  | null         | -                         |
| `instrumen`    | ❌ No    | string  | from periode | Max 50 chars              |
| `kategori`     | ❌ No    | string  | null         | Max 100 chars             |
| `bobot`        | ❌ No    | number  | null         | 0-100                     |
| `parent_id`    | ❌ No    | integer | null         | Must exist & same periode |
| `urutan`       | ❌ No    | integer | auto         | Auto-generated            |
| `is_mandatory` | ❌ No    | boolean | true         | -                         |
| `metadata`     | ❌ No    | object  | null         | Custom data               |

---

## ⚡ cURL Examples

### Add Single Butir

```bash
curl -X POST http://localhost:8000/api/periode-akreditasi/5/add-butir \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "kode": "1.1",
    "nama": "Visi, Misi, Tujuan",
    "kategori": "Tata Pamong",
    "bobot": 5.5
  }'
```

### Add Multiple Butir

```bash
curl -X POST http://localhost:8000/api/periode-akreditasi/5/add-multiple-butir \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "butirs": [
        {"kode": "1", "nama": "Tata Pamong"},
        {"kode": "2", "nama": "Mahasiswa"}
    ]
  }'
```

---

## ✅ Success Response

### Single Butir (201 Created)

```json
{
    "success": true,
    "message": "Butir berhasil ditambahkan ke periode",
    "data": {
        "id": 123,
        "kode": "1.1",
        "nama": "Visi, Misi, Tujuan",
        "periode_akreditasi_id": 5,
        ...
    }
}
```

### Multiple Butir (201 Created)

```json
{
    "success": true,
    "message": "Butir berhasil ditambahkan ke periode",
    "data": {
        "created_count": 2,
        "butirs": [...]
    }
}
```

---

## ❌ Common Errors

### 1. Required Fields Missing (422)

```json
{
  "message": "The kode field is required.",
  "errors": {
    "kode": ["The kode field is required."]
  }
}
```

### 2. Periode Not Found (422)

```json
{
  "success": false,
  "message": "Gagal menambahkan butir ke periode",
  "error": "No query results for model [App\\Models\\PeriodeAkreditasi] 999"
}
```

### 3. Parent Not in Same Periode (422)

```json
{
  "success": false,
  "message": "Gagal menambahkan butir ke periode",
  "error": "Parent Butir harus berada di periode yang sama"
}
```

---

## 🎯 Common Use Cases

### 1. Add Parent Butir

```json
{
  "kode": "1",
  "nama": "Tata Pamong",
  "kategori": "Tata Pamong",
  "bobot": 18.0
}
```

### 2. Add Child Butir

```json
{
  "kode": "1.1",
  "nama": "Visi, Misi",
  "parent_id": 100,
  "kategori": "Tata Pamong",
  "bobot": 5.5
}
```

### 3. Add with Metadata

```json
{
  "kode": "2",
  "nama": "Mahasiswa",
  "metadata": {
    "pic": "Kepala Bagian",
    "deadline": "2025-12-31",
    "priority": "high"
  }
}
```

### 4. Batch Add

```json
{
  "butirs": [
    { "kode": "1", "nama": "Tata Pamong", "bobot": 18 },
    { "kode": "2", "nama": "Mahasiswa", "bobot": 15 },
    { "kode": "3", "nama": "SDM", "bobot": 20 }
  ]
}
```

---

## 🔗 Related Endpoints

| Endpoint                                            | Method | Description            |
| --------------------------------------------------- | ------ | ---------------------- |
| `/periode-akreditasi/{id}`                          | GET    | Get periode detail     |
| `/periode-akreditasi/{id}/butir-count`              | GET    | Count butir in periode |
| `/periode-akreditasi/{id}/copy-butir-from-template` | POST   | Copy all from template |
| `/periode-akreditasi/{id}/copy-butir-from-periode`  | POST   | Copy all from periode  |
| `/butir-akreditasi`                                 | GET    | List all butir         |
| `/butir-akreditasi/{id}`                            | PUT    | Update butir           |
| `/butir-akreditasi/{id}`                            | DELETE | Delete butir           |

---

## 💡 Tips

1. **Auto-generate urutan**: Jangan isi field `urutan`, biarkan sistem auto-generate
2. **Instrumen inheritance**: Jika periode sudah punya instrumen, tidak perlu isi field `instrumen`
3. **Parent validation**: Pastikan parent_id ada dan di periode yang sama
4. **Batch processing**: Gunakan `/add-multiple-butir` untuk efisiensi jika menambahkan banyak butir
5. **Metadata flexibility**: Gunakan field `metadata` untuk custom data yang tidak ada di schema

---

## 📚 Full Documentation

- **[Complete API Documentation](API_PERIODE_AKREDITASI_ADD_BUTIR.md)**
- **[HTTP Examples](examples/add-butir-to-periode-example.http)**
- **[Changelog](CHANGELOG_ADD_BUTIR_FEATURE.md)**
