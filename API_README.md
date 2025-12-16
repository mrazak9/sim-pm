# 📚 Dokumentasi API SIM-PM

Dokumentasi lengkap untuk API Sistem Informasi Manajemen Penjaminan Mutu (SIM-PM).

## 🎯 Akses Cepat

### Swagger UI (Interactive Documentation)

```
http://localhost:8000/api/documentation
```

Dokumentasi interaktif dengan fitur testing langsung dari browser.

### Dokumentasi File

- **[Quick Reference](docs/QUICK_REFERENCE.md)** - Referensi cepat untuk developer
- **[API Documentation](docs/API_DOCUMENTATION.md)** - Dokumentasi lengkap semua endpoint
- **[Swagger Guide](docs/SWAGGER_GUIDE.md)** - Panduan lengkap menggunakan Swagger
- **[Implementation Summary](docs/IMPLEMENTATION_SUMMARY.md)** - Summary implementasi

### Testing Tools

- **[Postman Collection](docs/postman_collection.json)** - Import ke Postman untuk testing

## 🚀 Quick Start

### 1. Login dan Dapatkan Token

**Request:**

```bash
POST http://localhost:8000/api/login
Content-Type: application/json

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
        "user": {...},
        "token": "1|abcdefghijklmnopqrstuvwxyz"
    }
}
```

### 2. Gunakan Token untuk Request Lainnya

```bash
GET http://localhost:8000/api/me
Authorization: Bearer {your-token}
Accept: application/json
```

## 📖 Dokumentasi Tersedia

### 1. Swagger UI (Recommended)

- **URL:** `http://localhost:8000/api/documentation`
- **Fitur:**
  - ✅ Interactive testing
  - ✅ Try endpoints langsung
  - ✅ View request/response schemas
  - ✅ Auto-complete
  - ✅ Code generation

### 2. Markdown Documentation

- **File:** `docs/API_DOCUMENTATION.md`
- **Fitur:**
  - ✅ Complete endpoint list
  - ✅ Request/response examples
  - ✅ Error handling guide
  - ✅ Best practices
  - ✅ Rate limiting info

### 3. Postman Collection

- **File:** `docs/postman_collection.json`
- **Fitur:**
  - ✅ Pre-configured requests
  - ✅ Auto-save token
  - ✅ Environment variables
  - ✅ Organized by modules

### 4. Developer Guides

- **Quick Reference:** `docs/QUICK_REFERENCE.md`
- **Swagger Guide:** `docs/SWAGGER_GUIDE.md`
- **Implementation Summary:** `docs/IMPLEMENTATION_SUMMARY.md`

## 🔐 Autentikasi

API menggunakan **Laravel Sanctum** dengan Bearer Token authentication.

### Format Header

```
Authorization: Bearer {your-token}
Accept: application/json
Content-Type: application/json
```

### Mendapatkan Token

1. Login via `POST /api/login`
2. Copy token dari response
3. Gunakan token di header semua request

### Token Management

- Token tidak expire (configurable)
- Logout akan menghapus token
- Satu user bisa punya multiple tokens

## 📊 Response Format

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

### Validation Error

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "field_name": ["Error message"]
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
    "total": 150
  }
}
```

## 🏷️ Modul API

### Authentication

- Login/Logout
- Get current user
- Change password

### Dashboard

- Dashboard utama
- Dashboard dosen
- Dashboard tendik

### Admin

- Login statistics
- Browser statistics
- User role management

### User Management

- CRUD users
- Assign roles
- User statistics

### Master Data

- Unit Kerja
- Program Studi
- Jabatan
- Tahun Akademik

### Akreditasi

- Periode akreditasi
  - CRUD periode akreditasi
  - Copy butir dari template
  - Copy butir dari periode lain
  - **[Menambahkan butir ke periode](docs/API_PERIODE_AKREDITASI_ADD_BUTIR.md)** ⭐ NEW
  - Dashboard & statistik
  - Gap analysis
  - Scoring simulation
- Butir akreditasi
- Pengisian butir
- Dokumen akreditasi

### Audit

- Audit plans
- Audit schedules
- Audit findings
- RTL (Rencana Tindak Lanjut)

### SPMI

- SPMI standards
- SPMI indicators
- SPMI monitoring
- RTM (Rapat Tinjauan Manajemen)

### Kuesioner

- Surveys/Kuesioner
- Survey questions
- Survey responses
- Analytics

### Documents

- Document management
- Document categories
- Upload/Download
- Version control

## 🧪 Testing

### Dengan Swagger UI

1. Buka `http://localhost:8000/api/documentation`
2. Klik "Authorize"
3. Masukkan: `Bearer {token}`
4. Pilih endpoint
5. Klik "Try it out"
6. Isi parameters
7. Klik "Execute"

### Dengan Postman

1. Import `docs/postman_collection.json`
2. Set environment variable `base_url`
3. Run request "Login"
4. Token otomatis tersimpan
5. Test endpoint lainnya

### Dengan cURL

```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password123"}'

# Get user info
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

## 🔧 Untuk Developer

### Generate Dokumentasi

```bash
php artisan l5-swagger:generate
```

### Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan l5-swagger:generate
```

### Menambah Endpoint Baru

1. Tambahkan annotations di controller
2. Generate dokumentasi
3. Test di Swagger UI
4. Update markdown documentation (optional)

### Contoh Annotation

```php
/**
 * @OA\Get(
 *     path="/api/endpoint",
 *     tags={"Module"},
 *     summary="Description",
 *     security={{"sanctum":{}}},
 *     @OA\Response(response=200, description="Success")
 * )
 */
public function index()
{
    // Your code
}
```

Lihat [Swagger Guide](docs/SWAGGER_GUIDE.md) untuk panduan lengkap.

## 📝 HTTP Status Codes

- `200 OK` - Request berhasil
- `201 Created` - Resource berhasil dibuat
- `400 Bad Request` - Request tidak valid
- `401 Unauthorized` - Tidak terautentikasi
- `403 Forbidden` - Tidak memiliki akses
- `404 Not Found` - Resource tidak ditemukan
- `422 Unprocessable Entity` - Validation error
- `500 Internal Server Error` - Server error

## ⚡ Rate Limiting

- **Authenticated users:** 60 requests/minute
- **Unauthenticated users:** 10 requests/minute

Response headers:

```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
```

## 🔍 Pencarian & Filter

Banyak endpoint mendukung query parameters untuk filtering:

```bash
GET /api/users?search=john&is_active=true&per_page=15
GET /api/program-studi?jenjang=S1
GET /api/unit-kerja?search=fakultas
```

## 📦 Pagination

Endpoint yang mengembalikan list data biasanya support pagination:

**Query Parameters:**

- `page` - Nomor halaman (default: 1)
- `per_page` - Jumlah data per halaman (default: 15)

**Response:**

```json
{
    "success": true,
    "data": [...],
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

## 🛠️ Troubleshooting

### Swagger UI tidak muncul

1. Pastikan route accessible: `http://localhost:8000/api/documentation`
2. Check file generated: `storage/api-docs/api-docs.json`
3. Check permissions folder `storage/`

### Token tidak valid

1. Pastikan format: `Bearer {token}`
2. Check token belum expired
3. Login ulang untuk token baru

### Dokumentasi tidak update

```bash
php artisan config:clear
php artisan cache:clear
php artisan l5-swagger:generate
```

## 📞 Support

Untuk pertanyaan atau issue:

- **Email:** admin@example.com
- **GitHub:** https://github.com/your-repo/issues
- **Documentation:** Lihat folder `docs/`

## 📄 License

MIT License

## 🎓 Resources

- [Swagger/OpenAPI Specification](https://swagger.io/specification/)
- [Laravel Sanctum Documentation](https://laravel.com/docs/sanctum)
- [L5-Swagger Package](https://github.com/DarkaOnLine/L5-Swagger)
- [Postman Documentation](https://learning.postman.com/)

---

**Version:** 1.0.0  
**Last Updated:** December 2024  
**Status:** ✅ Production Ready

---

## 📚 Dokumentasi Lengkap

Untuk dokumentasi lebih detail, lihat:

1. **[Quick Reference](docs/QUICK_REFERENCE.md)** - Cheat sheet untuk developer
2. **[API Documentation](docs/API_DOCUMENTATION.md)** - Dokumentasi lengkap semua endpoint
3. **[Swagger Guide](docs/SWAGGER_GUIDE.md)** - Cara menggunakan dan menambah dokumentasi
4. **[Implementation Summary](docs/IMPLEMENTATION_SUMMARY.md)** - Summary implementasi

**Happy Coding! 🚀**
