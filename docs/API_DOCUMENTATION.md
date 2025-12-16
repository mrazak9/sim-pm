# SIM-PM API Documentation

## Daftar Isi

1. [Pendahuluan](#pendahuluan)
2. [Base URL](#base-url)
3. [Autentikasi](#autentikasi)
4. [Response Format](#response-format)
5. [Endpoints](#endpoints)
6. [Error Handling](#error-handling)

## Pendahuluan

Dokumentasi API untuk Sistem Informasi Manajemen Penjaminan Mutu (SIM-PM). API ini menggunakan RESTful architecture dengan JSON sebagai format data.

## Base URL

```
Development: http://localhost:8000/api
Production: https://your-domain.com/api
```

## Autentikasi

API menggunakan Laravel Sanctum untuk autentikasi. Setelah login, Anda akan menerima token yang harus disertakan dalam setiap request.

### Header Format

```
Authorization: Bearer {your-token}
Accept: application/json
Content-Type: application/json
```

## Response Format

### Success Response

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {}
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error message",
  "error": "Detailed error information"
}
```

### Validation Error Response

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "field_name": ["Error message 1", "Error message 2"]
  }
}
```

### Paginated Response

```json
{
  "success": true,
  "data": [],
  "meta": {
    "current_page": 1,
    "last_page": 10,
    "per_page": 15,
    "total": 150,
    "from": 1,
    "to": 15
  }
}
```

## Endpoints

### Authentication

#### POST /api/login

Login user dan mendapatkan token autentikasi.

**Request Body:**

```json
{
  "email": "admin@example.com",
  "password": "password123"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "roles": [
        {
          "name": "Administrator",
          "code": "admin"
        }
      ],
      "permissions": [{ "name": "manage-users" }, { "name": "manage-roles" }]
    },
    "token": "1|abcdefghijklmnopqrstuvwxyz"
  }
}
```

#### POST /api/logout

Logout user dan hapus token.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
  "success": true,
  "message": "Logout berhasil"
}
```

#### GET /api/me

Mendapatkan informasi user yang sedang login.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com",
        "roles": [...],
        "permissions": [...]
    }
}
```

#### POST /api/auth/change-password

Mengubah password user.

**Headers:** `Authorization: Bearer {token}`

**Request Body:**

```json
{
  "old_password": "oldpassword123",
  "new_password": "newpassword123"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Password berhasil diubah"
}
```

---

### Dashboard

#### GET /api/dashboard

Mendapatkan data dashboard utama.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
    "success": true,
    "data": {
        "periode_aktif": "2024/2025",
        "student_body": {...},
        "mahasiswa_asal": [...],
        "fakultas_list": [...],
        "prodi_list": [...]
    }
}
```

#### GET /api/dashboard/dosen

Mendapatkan data dashboard dosen.

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**

- `periode` (optional): Periode akademik (default: periode aktif)

**Response:**

```json
{
    "success": true,
    "data": {
        "periode_aktif": "20241",
        "dosen_per_jenjang": [...],
        "dosen_per_jabatan": [...],
        "total_dosen": 150,
        "total_mahasiswa": 3000
    }
}
```

---

### Admin Dashboard

#### GET /api/admin/login-statistics

Mendapatkan statistik login user (14 hari terakhir).

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**

- `start_date` (optional): Tanggal mulai (format: Y-m-d)
- `end_date` (optional): Tanggal akhir (format: Y-m-d)

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "date": "2024-01-01",
      "count": 45
    },
    {
      "date": "2024-01-02",
      "count": 52
    }
  ]
}
```

#### GET /api/admin/browser-statistics

Mendapatkan statistik browser yang digunakan user.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "browser": "Chrome",
      "count": 150
    },
    {
      "browser": "Firefox",
      "count": 45
    }
  ]
}
```

#### GET /api/admin/user-roles

Mendapatkan daftar user dengan roles mereka.

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**

- `search` (optional): Pencarian berdasarkan nama/email
- `role` (optional): Filter berdasarkan role
- `per_page` (optional): Jumlah data per halaman (default: 15)

**Response:**

```json
{
    "success": true,
    "data": [...],
    "meta": {
        "current_page": 1,
        "last_page": 10,
        "per_page": 15,
        "total": 150
    }
}
```

#### POST /api/admin/change-role

Mengubah role user.

**Headers:** `Authorization: Bearer {token}`

**Request Body:**

```json
{
  "userid": 123,
  "role_code": "admin",
  "unit_code": "10110000"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Role berhasil diubah"
}
```

---

### User Management

#### GET /api/users

Mendapatkan daftar user.

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**

- `search` (optional): Pencarian berdasarkan nama/email/username
- `is_active` (optional): Filter berdasarkan status aktif (true/false)
- `role` (optional): Filter berdasarkan role code
- `unit_kerja_id` (optional): Filter berdasarkan unit kerja
- `per_page` (optional): Jumlah data per halaman (default: 15)

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "username": "johndoe",
            "is_active": true,
            "roles": [...],
            "unit_kerja": {...}
        }
    ],
    "meta": {...}
}
```

#### POST /api/users

Membuat user baru.

**Headers:** `Authorization: Bearer {token}`

**Request Body:**

```json
{
  "username": "johndoe",
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "is_active": true,
  "roles": ["admin"],
  "unit_code": "10110000"
}
```

**Response:**

```json
{
    "success": true,
    "message": "User berhasil dibuat",
    "data": {...}
}
```

#### GET /api/users/{id}

Mendapatkan detail user.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "roles": [...],
        "permissions": [...]
    }
}
```

#### PUT /api/users/{id}

Mengupdate user.

**Headers:** `Authorization: Bearer {token}`

**Request Body:**

```json
{
  "name": "John Doe Updated",
  "email": "john.updated@example.com",
  "is_active": true,
  "roles": ["admin", "staff"]
}
```

**Response:**

```json
{
    "success": true,
    "message": "User berhasil diupdate",
    "data": {...}
}
```

#### DELETE /api/users/{id}

Menghapus user.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
  "success": true,
  "message": "User berhasil dihapus"
}
```

---

### Admin Role Management

#### GET /api/admin/roles

Mendapatkan daftar roles.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "koderole": "admin",
      "namarole": "Administrator",
      "keterangan": "Full access"
    }
  ]
}
```

#### POST /api/admin/roles

Membuat role baru.

**Headers:** `Authorization: Bearer {token}`

**Request Body:**

```json
{
  "koderole": "newrole",
  "namarole": "New Role",
  "keterangan": "Role description"
}
```

#### GET /api/admin/roles/{koderole}

Mendapatkan detail role.

#### PUT /api/admin/roles/{koderole}

Mengupdate role.

#### DELETE /api/admin/roles/{koderole}

Menghapus role.

---

### Admin User Management

#### GET /api/admin/users

Mendapatkan daftar user (admin view).

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**

- `search` (optional): Pencarian
- `is_active` (optional): Filter status
- `role` (optional): Filter role
- `per_page` (optional): Jumlah per halaman

#### GET /api/admin/users/available-roles

Mendapatkan daftar roles yang tersedia.

**Headers:** `Authorization: Bearer {token}`

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "koderole": "admin",
      "namarole": "Administrator"
    }
  ]
}
```

#### POST /api/admin/users/{userid}/roles

Assign role ke user.

**Headers:** `Authorization: Bearer {token}`

**Request Body:**

```json
{
  "koderole": "admin",
  "kodeunit": "10110000"
}
```

#### DELETE /api/admin/users/{userid}/roles

Remove role dari user.

**Headers:** `Authorization: Bearer {token}`

**Request Body:**

```json
{
  "koderole": "admin"
}
```

---

### Master Data - Unit Kerja

#### GET /api/unit-kerja

Mendapatkan daftar unit kerja.

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**

- `search` (optional): Pencarian
- `per_page` (optional): Jumlah per halaman

#### GET /api/unit-kerja/active

Mendapatkan unit kerja yang aktif.

#### GET /api/unit-kerja/roots

Mendapatkan unit kerja root (tanpa parent).

#### GET /api/unit-kerja/children/{parentId}

Mendapatkan unit kerja children dari parent tertentu.

#### GET /api/unit-kerja/statistics

Mendapatkan statistik unit kerja.

---

### Master Data - Program Studi

#### GET /api/program-studi

Mendapatkan daftar program studi.

#### GET /api/program-studi/active

Mendapatkan program studi yang aktif.

#### GET /api/program-studi/by-jenjang

Mendapatkan program studi berdasarkan jenjang.

**Query Parameters:**

- `jenjang`: Kode jenjang (S1, S2, S3, D3, D4)

#### GET /api/program-studi/by-unit-kerja

Mendapatkan program studi berdasarkan unit kerja.

**Query Parameters:**

- `unit_kerja_id`: ID unit kerja

---

### Akreditasi

#### GET /api/periode-akreditasi

Mendapatkan daftar periode akreditasi.

#### GET /api/periode-akreditasi/{id}/dashboard

Mendapatkan dashboard periode akreditasi.

#### GET /api/periode-akreditasi/{id}/statistics

Mendapatkan statistik periode akreditasi.

#### GET /api/butir-akreditasi

Mendapatkan daftar butir akreditasi.

#### GET /api/pengisian-butir

Mendapatkan daftar pengisian butir.

#### POST /api/pengisian-butir/{id}/submit

Submit pengisian butir.

#### POST /api/pengisian-butir/{id}/approve

Approve pengisian butir.

---

### Audit

#### GET /api/audit-plans

Mendapatkan daftar audit plan.

#### GET /api/audit-schedules

Mendapatkan daftar audit schedule.

#### GET /api/audit-findings

Mendapatkan daftar audit finding.

#### POST /api/audit-findings/{id}/resolve

Resolve audit finding.

---

### SPMI

#### GET /api/spmi-standards

Mendapatkan daftar standar SPMI.

#### GET /api/spmi-indicators

Mendapatkan daftar indikator SPMI.

#### GET /api/spmi-monitorings

Mendapatkan daftar monitoring SPMI.

---

### Kuesioner

#### GET /api/surveys

Mendapatkan daftar survey/kuesioner.

#### GET /api/surveys/published

Mendapatkan survey yang sudah dipublish.

#### POST /api/surveys/{surveyId}/responses

Submit response kuesioner.

#### GET /api/surveys/{surveyId}/analytics

Mendapatkan analitik hasil kuesioner.

---

### Documents

#### GET /api/documents

Mendapatkan daftar dokumen.

#### GET /api/documents/my-documents

Mendapatkan dokumen milik user.

#### GET /api/documents/{id}/download

Download dokumen.

#### POST /api/documents

Upload dokumen baru.

**Request:** multipart/form-data

- `file`: File dokumen
- `title`: Judul dokumen
- `category_id`: ID kategori
- `description`: Deskripsi (optional)

---

## Error Handling

### HTTP Status Codes

- `200 OK`: Request berhasil
- `201 Created`: Resource berhasil dibuat
- `400 Bad Request`: Request tidak valid
- `401 Unauthorized`: Tidak terautentikasi
- `403 Forbidden`: Tidak memiliki akses
- `404 Not Found`: Resource tidak ditemukan
- `422 Unprocessable Entity`: Validation error
- `500 Internal Server Error`: Server error

### Common Error Messages

```json
{
  "success": false,
  "message": "Unauthorized",
  "error": "Token tidak valid atau sudah expired"
}
```

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": ["Email field is required"],
    "password": ["Password must be at least 6 characters"]
  }
}
```

---

## Rate Limiting

API memiliki rate limiting untuk mencegah abuse:

- 60 requests per menit untuk authenticated users
- 10 requests per menit untuk unauthenticated users

Response headers:

```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
```

---

## Swagger UI

Dokumentasi interaktif tersedia di:

```
http://localhost:8000/api/documentation
```

Anda dapat mencoba semua endpoint langsung dari Swagger UI dengan memasukkan token autentikasi.

---

## Postman Collection

Import Postman collection untuk testing:

1. Download file `postman_collection.json`
2. Import ke Postman
3. Set environment variable `base_url` dan `token`

---

## Support

Untuk pertanyaan atau issue, hubungi:

- Email: admin@example.com
- GitHub: https://github.com/your-repo

---

**Last Updated:** December 2024
**Version:** 1.0.0
