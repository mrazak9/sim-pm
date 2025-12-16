# 📚 Dokumentasi API SIM-PM

Selamat datang di dokumentasi API Sistem Informasi Manajemen Penjaminan Mutu (SIM-PM).

> **💡 Tip:** Untuk overview lengkap, lihat [API_README.md](../API_README.md) di root folder.

## 📚 Daftar Dokumentasi

1. **[API Documentation](API_DOCUMENTATION.md)** - Dokumentasi lengkap semua endpoint API
2. **[Swagger UI](#swagger-ui)** - Dokumentasi interaktif
3. **[Postman Collection](#postman-collection)** - Collection untuk testing

## 🚀 Quick Start

### 1. Akses Swagger UI

Buka browser dan akses:

```
http://localhost:8000/api/documentation
```

Swagger UI menyediakan interface interaktif untuk:

- Melihat semua endpoint yang tersedia
- Melihat request/response schema
- Testing endpoint langsung dari browser
- Generate code snippets

### 2. Autentikasi

Untuk menggunakan endpoint yang memerlukan autentikasi:

1. Login melalui endpoint `/api/login`
2. Copy token dari response
3. Klik tombol "Authorize" di Swagger UI
4. Masukkan token dengan format: `Bearer {your-token}`
5. Klik "Authorize"

Sekarang Anda bisa testing semua protected endpoints.

### 3. Testing dengan Postman

1. Import file `postman_collection.json` ke Postman
2. Set environment variables:
   - `base_url`: `http://localhost:8000/api`
   - `token`: (akan otomatis ter-set setelah login)
3. Jalankan request "Login" di folder "Authentication"
4. Token akan otomatis tersimpan dan digunakan untuk request berikutnya

## 📖 Struktur Dokumentasi

### API Documentation (Markdown)

File `API_DOCUMENTATION.md` berisi:

- Daftar lengkap semua endpoint
- Request/response examples
- Query parameters
- Error handling
- Rate limiting
- Best practices

### Swagger/OpenAPI

Swagger documentation di-generate dari annotations di controller:

- Otomatis update saat code berubah
- Interactive testing
- Schema validation
- Code generation support

### Postman Collection

File `postman_collection.json` berisi:

- Pre-configured requests
- Environment variables
- Auto-save token after login
- Organized by modules

## 🔧 Generate Swagger Documentation

Jika Anda menambahkan atau mengubah annotations di controller, generate ulang dokumentasi:

```bash
php artisan l5-swagger:generate
```

## 📝 Menambahkan Dokumentasi untuk Endpoint Baru

### 1. Tambahkan Annotations di Controller

```php
/**
 * @OA\Get(
 *     path="/api/your-endpoint",
 *     tags={"Your Module"},
 *     summary="Endpoint description",
 *     description="Detailed description",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="param_name",
 *         in="query",
 *         description="Parameter description",
 *         required=false,
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Success",
 *         @OA\JsonContent(ref="#/components/schemas/YourSchema")
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized",
 *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
 *     )
 * )
 */
public function yourMethod(Request $request)
{
    // Your code
}
```

### 2. Generate Dokumentasi

```bash
php artisan l5-swagger:generate
```

### 3. Update API_DOCUMENTATION.md

Tambahkan dokumentasi manual di file markdown untuk referensi lengkap.

## 🏷️ Tags yang Tersedia

- **Authentication** - Endpoints untuk autentikasi
- **Dashboard** - Endpoints untuk dashboard
- **Admin** - Endpoints untuk admin management
- **Users** - Endpoints untuk user management
- **Master Data** - Endpoints untuk master data
- **Akreditasi** - Endpoints untuk modul akreditasi
- **Audit** - Endpoints untuk modul audit
- **SPMI** - Endpoints untuk modul SPMI
- **Kuesioner** - Endpoints untuk modul kuesioner
- **Documents** - Endpoints untuk document management

## 🔐 Security

API menggunakan Laravel Sanctum untuk autentikasi:

- Token-based authentication
- Secure token storage
- Token expiration
- Rate limiting

## 📊 Response Format

Semua response menggunakan format standar:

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
  "error": "Detailed error"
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

## 🧪 Testing

### Manual Testing dengan Swagger UI

1. Buka `http://localhost:8000/api/documentation`
2. Authorize dengan token
3. Pilih endpoint
4. Klik "Try it out"
5. Isi parameters
6. Klik "Execute"

### Automated Testing dengan Postman

1. Import collection
2. Set environment
3. Run collection atau individual requests
4. View results

### Unit Testing

```bash
php artisan test
```

## 📦 Dependencies

- **darkaonline/l5-swagger** - Swagger/OpenAPI documentation generator
- **Laravel Sanctum** - API authentication
- **Laravel Framework** - Core framework

## 🔄 Update Documentation

Dokumentasi harus di-update ketika:

- Menambah endpoint baru
- Mengubah request/response format
- Menambah/mengubah parameters
- Mengubah authentication method
- Menambah error codes baru

## 📞 Support

Jika ada pertanyaan atau issue:

- Email: admin@example.com
- GitHub Issues: https://github.com/your-repo/issues

## 📄 License

MIT License

---

**Last Updated:** December 2024
**Version:** 1.0.0
