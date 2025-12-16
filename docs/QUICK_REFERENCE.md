# Quick Reference - API Documentation

## 🚀 Quick Start

### Akses Swagger UI

```
http://localhost:8000/api/documentation
```

### Generate Dokumentasi

```bash
php artisan l5-swagger:generate
```

### Clear Cache

```bash
php artisan config:clear && php artisan cache:clear && php artisan l5-swagger:generate
```

## 🔐 Authentication

### Login

```bash
POST /api/login
Content-Type: application/json

{
    "email": "admin@example.com",
    "password": "password123"
}
```

### Use Token

```bash
Authorization: Bearer {your-token}
```

## 📝 Annotation Templates

### GET Endpoint (Public)

```php
/**
 * @OA\Get(
 *     path="/api/endpoint",
 *     tags={"Module"},
 *     summary="Description",
 *     @OA\Response(response=200, description="Success")
 * )
 */
```

### GET Endpoint (Protected)

```php
/**
 * @OA\Get(
 *     path="/api/endpoint",
 *     tags={"Module"},
 *     summary="Description",
 *     security={{"sanctum":{}}},
 *     @OA\Response(response=200, description="Success"),
 *     @OA\Response(response=401, description="Unauthorized")
 * )
 */
```

### POST Endpoint

```php
/**
 * @OA\Post(
 *     path="/api/endpoint",
 *     tags={"Module"},
 *     summary="Description",
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"field1"},
 *             @OA\Property(property="field1", type="string", example="value")
 *         )
 *     ),
 *     @OA\Response(response=201, description="Created"),
 *     @OA\Response(response=422, description="Validation error")
 * )
 */
```

### PUT Endpoint

```php
/**
 * @OA\Put(
 *     path="/api/endpoint/{id}",
 *     tags={"Module"},
 *     summary="Description",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="field1", type="string")
 *         )
 *     ),
 *     @OA\Response(response=200, description="Updated")
 * )
 */
```

### DELETE Endpoint

```php
/**
 * @OA\Delete(
 *     path="/api/endpoint/{id}",
 *     tags={"Module"},
 *     summary="Description",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(response=200, description="Deleted")
 * )
 */
```

## 🏷️ Common Tags

```php
tags={"Authentication"}
tags={"Dashboard"}
tags={"Admin"}
tags={"Users"}
tags={"Master Data"}
tags={"Akreditasi"}
tags={"Audit"}
tags={"SPMI"}
tags={"Kuesioner"}
tags={"Documents"}
```

## 📦 Common Schemas

### Use Existing Schema

```php
@OA\JsonContent(ref="#/components/schemas/User")
@OA\JsonContent(ref="#/components/schemas/SuccessResponse")
@OA\JsonContent(ref="#/components/schemas/ErrorResponse")
@OA\JsonContent(ref="#/components/schemas/ValidationErrorResponse")
@OA\JsonContent(ref="#/components/schemas/PaginationMeta")
```

### Define New Schema

```php
/**
 * @OA\Schema(
 *     schema="ModelName",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Name")
 * )
 */
```

## 🔢 Data Types

```php
type="string"
type="integer"
type="number"
type="boolean"
type="array"
type="object"
```

### String Formats

```php
format="date"           // Y-m-d
format="date-time"      // Y-m-d H:i:s
format="email"
format="password"
format="uri"
format="uuid"
```

## 📋 Parameters

### Query Parameter

```php
@OA\Parameter(
    name="search",
    in="query",
    description="Search keyword",
    required=false,
    @OA\Schema(type="string")
)
```

### Path Parameter

```php
@OA\Parameter(
    name="id",
    in="path",
    description="Resource ID",
    required=true,
    @OA\Schema(type="integer")
)
```

### Multiple Parameters

```php
@OA\Parameter(name="page", in="query", @OA\Schema(type="integer")),
@OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
@OA\Parameter(name="search", in="query", @OA\Schema(type="string"))
```

## 📤 Request Body

### Simple

```php
@OA\RequestBody(
    required=true,
    @OA\JsonContent(
        @OA\Property(property="name", type="string", example="John")
    )
)
```

### With Required Fields

```php
@OA\RequestBody(
    required=true,
    @OA\JsonContent(
        required={"name","email"},
        @OA\Property(property="name", type="string", example="John"),
        @OA\Property(property="email", type="string", format="email", example="john@example.com")
    )
)
```

### With Nested Object

```php
@OA\RequestBody(
    required=true,
    @OA\JsonContent(
        @OA\Property(property="name", type="string"),
        @OA\Property(
            property="address",
            type="object",
            @OA\Property(property="street", type="string"),
            @OA\Property(property="city", type="string")
        )
    )
)
```

### With Array

```php
@OA\RequestBody(
    required=true,
    @OA\JsonContent(
        @OA\Property(property="name", type="string"),
        @OA\Property(
            property="roles",
            type="array",
            @OA\Items(type="string")
        )
    )
)
```

## 📥 Responses

### Simple Success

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

### With Data Object

```php
@OA\Response(
    response=200,
    description="Success",
    @OA\JsonContent(
        @OA\Property(property="success", type="boolean", example=true),
        @OA\Property(property="data", ref="#/components/schemas/User")
    )
)
```

### With Array Data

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
        )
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

### Multiple Responses

```php
@OA\Response(response=200, description="Success"),
@OA\Response(response=401, description="Unauthorized"),
@OA\Response(response=404, description="Not Found"),
@OA\Response(response=422, description="Validation Error"),
@OA\Response(response=500, description="Server Error")
```

## 🔒 Security

### Protected Endpoint

```php
security={{"sanctum":{}}}
```

### Public Endpoint

```php
// No security parameter needed
```

## 📁 File Structure

```
app/Http/Controllers/
├── Controller.php                    # Base info & tags
└── Api/
    ├── YourController.php           # Your endpoints
    └── Schemas/
        ├── CommonSchemas.php        # Common schemas
        └── YourSchemas.php          # Your schemas
```

## 🧪 Testing

### Swagger UI

1. Open `http://localhost:8000/api/documentation`
2. Click "Authorize"
3. Enter: `Bearer {token}`
4. Try endpoints

### Postman

1. Import `docs/postman_collection.json`
2. Set `base_url` variable
3. Run "Login" request
4. Token auto-saved
5. Test other endpoints

### cURL

```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password123"}'

# Use token
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

## 🐛 Troubleshooting

### Documentation not updating

```bash
php artisan config:clear
php artisan cache:clear
php artisan l5-swagger:generate
```

### Swagger UI not loading

- Check route: `/api/documentation`
- Check file: `storage/api-docs/api-docs.json`
- Check permissions: `storage/` folder

### Annotations not found

- Check namespace
- Check syntax
- Check file in `app/` directory

## 📚 Resources

- [Full Documentation](API_DOCUMENTATION.md)
- [Developer Guide](SWAGGER_GUIDE.md)
- [Implementation Summary](IMPLEMENTATION_SUMMARY.md)
- [Swagger Specification](https://swagger.io/specification/)

## 💡 Tips

1. **Always generate after changes**

   ```bash
   php artisan l5-swagger:generate
   ```

2. **Test in Swagger UI**

   - Verify request/response format
   - Check examples
   - Test authentication

3. **Keep schemas DRY**

   - Create reusable schemas
   - Use `ref` instead of duplicating

4. **Document all responses**

   - Success cases
   - Error cases
   - Validation errors

5. **Use meaningful examples**
   - Realistic data
   - Clear field names
   - Proper formats

---

**Quick Reference v1.0.0**
