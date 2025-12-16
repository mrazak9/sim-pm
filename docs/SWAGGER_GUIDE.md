# Panduan Swagger/OpenAPI untuk Developer

## Instalasi

Package Swagger sudah terinstall. Jika perlu install ulang:

```bash
composer require "darkaonline/l5-swagger:^8.0"
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
```

## Konfigurasi

### 1. Environment Variables

Tambahkan ke file `.env`:

```env
L5_SWAGGER_CONST_HOST=http://localhost:8000
L5_SWAGGER_USE_ABSOLUTE_PATH=true
L5_FORMAT_TO_USE_FOR_DOCS=json
```

### 2. Config File

File konfigurasi ada di `config/l5-swagger.php`. Sudah dikonfigurasi dengan:

- Title: "SIM-PM API Documentation"
- Route: `/api/documentation`
- Annotations path: `app/`

## Cara Menggunakan

### 1. Akses Swagger UI

Buka browser:

```
http://localhost:8000/api/documentation
```

### 2. Generate Documentation

Setiap kali mengubah annotations:

```bash
php artisan l5-swagger:generate
```

### 3. Clear Cache (jika perlu)

```bash
php artisan config:clear
php artisan cache:clear
php artisan l5-swagger:generate
```

## Menulis Annotations

### Basic Controller Setup

Di `Controller.php` (base controller):

```php
/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API Title",
 *     description="API Description"
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="API Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
class Controller extends BaseController
{
    // ...
}
```

### GET Endpoint (Public)

```php
/**
 * @OA\Get(
 *     path="/api/endpoint",
 *     tags={"Module Name"},
 *     summary="Short description",
 *     description="Detailed description",
 *     @OA\Response(
 *         response=200,
 *         description="Success",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data", type="object")
 *         )
 *     )
 * )
 */
public function index()
{
    // ...
}
```

### GET Endpoint (Protected)

```php
/**
 * @OA\Get(
 *     path="/api/endpoint",
 *     tags={"Module Name"},
 *     summary="Short description",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="search",
 *         in="query",
 *         description="Search keyword",
 *         required=false,
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Success",
 *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized",
 *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
 *     )
 * )
 */
public function index(Request $request)
{
    // ...
}
```

### POST Endpoint

```php
/**
 * @OA\Post(
 *     path="/api/endpoint",
 *     tags={"Module Name"},
 *     summary="Create resource",
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","email"},
 *             @OA\Property(property="name", type="string", example="John Doe"),
 *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *             @OA\Property(property="age", type="integer", example=25)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Created",
 *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(ref="#/components/schemas/ValidationErrorResponse")
 *     )
 * )
 */
public function store(Request $request)
{
    // ...
}
```

### PUT/PATCH Endpoint

```php
/**
 * @OA\Put(
 *     path="/api/endpoint/{id}",
 *     tags={"Module Name"},
 *     summary="Update resource",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         description="Resource ID",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="name", type="string", example="John Doe Updated")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Updated",
 *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
 *     )
 * )
 */
public function update(Request $request, $id)
{
    // ...
}
```

### DELETE Endpoint

```php
/**
 * @OA\Delete(
 *     path="/api/endpoint/{id}",
 *     tags={"Module Name"},
 *     summary="Delete resource",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         description="Resource ID",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Deleted",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Resource deleted")
 *         )
 *     )
 * )
 */
public function destroy($id)
{
    // ...
}
```

## Schema Definitions

Buat file terpisah untuk schema yang reusable di `app/Http/Controllers/Api/Schemas/`:

```php
<?php

namespace App\Http\Controllers\Api\Schemas;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *     @OA\Property(
 *         property="roles",
 *         type="array",
 *         @OA\Items(
 *             type="object",
 *             @OA\Property(property="name", type="string", example="admin")
 *         )
 *     )
 * )
 */
class UserSchema
{
    // This class is only for documentation
}
```

Kemudian gunakan dengan `ref`:

```php
@OA\JsonContent(ref="#/components/schemas/User")
```

## Common Schemas

Schema yang sudah tersedia di `CommonSchemas.php`:

- `SuccessResponse`
- `ErrorResponse`
- `ValidationErrorResponse`
- `PaginationMeta`
- `User`
- `Role`
- `UnitKerja`

## Parameter Types

### Query Parameters

```php
@OA\Parameter(
    name="search",
    in="query",
    description="Search keyword",
    required=false,
    @OA\Schema(type="string")
)
```

### Path Parameters

```php
@OA\Parameter(
    name="id",
    in="path",
    description="Resource ID",
    required=true,
    @OA\Schema(type="integer")
)
```

### Header Parameters

```php
@OA\Parameter(
    name="X-Custom-Header",
    in="header",
    description="Custom header",
    required=false,
    @OA\Schema(type="string")
)
```

## Response Types

### Simple Response

```php
@OA\Response(
    response=200,
    description="Success",
    @OA\JsonContent(
        @OA\Property(property="success", type="boolean", example=true),
        @OA\Property(property="message", type="string", example="Success")
    )
)
```

### Array Response

```php
@OA\Response(
    response=200,
    description="Success",
    @OA\JsonContent(
        type="array",
        @OA\Items(ref="#/components/schemas/User")
    )
)
```

### Paginated Response

```php
@OA\Response(
    response=200,
    description="Success",
    @OA\JsonContent(
        @OA\Property(property="success", type="boolean", example=true),
        @OA\Property(
            property="data",
            type="array",
            @OA\Items(ref="#/components/schemas/User")
        ),
        @OA\Property(property="meta", ref="#/components/schemas/PaginationMeta")
    )
)
```

## Data Types

- `string` - String
- `integer` - Integer
- `number` - Float/Double
- `boolean` - Boolean
- `array` - Array
- `object` - Object

### String Formats

- `date` - Date (Y-m-d)
- `date-time` - DateTime (Y-m-d H:i:s)
- `email` - Email
- `password` - Password (hidden in UI)
- `uri` - URL
- `uuid` - UUID

## Tags

Gunakan tags untuk mengelompokkan endpoints:

```php
tags={"Authentication"}
tags={"Dashboard"}
tags={"Admin"}
tags={"Users"}
tags={"Master Data"}
```

## Security

Untuk endpoint yang memerlukan autentikasi:

```php
security={{"sanctum":{}}}
```

## Tips & Best Practices

### 1. Konsisten dengan Naming

- Gunakan nama yang deskriptif
- Ikuti konvensi REST
- Gunakan plural untuk collections

### 2. Dokumentasi Lengkap

- Tambahkan description yang jelas
- Sertakan contoh values
- Dokumentasikan semua possible responses

### 3. Reuse Schemas

- Buat schema terpisah untuk object yang sering digunakan
- Gunakan `ref` untuk menghindari duplikasi

### 4. Group by Tags

- Kelompokkan endpoint berdasarkan module
- Gunakan tag yang konsisten

### 5. Update Regularly

- Generate ulang setiap kali ada perubahan
- Test di Swagger UI
- Update markdown documentation juga

## Troubleshooting

### Error: Required @OA\PathItem() not found

Pastikan ada minimal satu endpoint dengan annotations lengkap.

### Documentation tidak update

```bash
php artisan config:clear
php artisan cache:clear
php artisan l5-swagger:generate
```

### Swagger UI tidak muncul

Cek:

1. Route `/api/documentation` accessible
2. File `storage/api-docs/api-docs.json` ter-generate
3. Permissions folder storage

### Annotations tidak terbaca

Pastikan:

1. Namespace benar
2. Syntax annotations benar
3. File ada di path `app/`

## Resources

- [Swagger/OpenAPI Specification](https://swagger.io/specification/)
- [L5-Swagger Documentation](https://github.com/DarkaOnLine/L5-Swagger)
- [Swagger Editor](https://editor.swagger.io/)

---

**Happy Documenting! 📝**
