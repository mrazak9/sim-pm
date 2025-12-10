# Badan Sertifikasi ISO - Bug Fixes

## Issues Fixed

### 1. Blank Response (Status 200 but empty body)

**Problem**: API returned status 200 but response body was empty string

**Root Cause**: `app/Http/Middleware/Authenticate.php` tried to redirect to `route('login')` which doesn't exist, causing an exception that resulted in blank response.

**Solution**:

```php
// Fixed redirectTo method
protected function redirectTo(Request $request): ?string
{
    if ($request->expectsJson() || $request->is('api/*')) {
        return null; // Return 401 JSON for API
    }
    return '/login'; // Redirect to /login for web
}
```

### 2. Insert Error - String Too Long

**Problem**: Error when creating new record:

```
SQLSTATE[22001]: String data, right truncated: 7 ERROR: value too long for type character varying(5)
```

**Root Cause**: Database column constraints didn't match validation rules:

- `kodebiroiso`: varchar(5) but validation was max:10
- `alamat`: varchar(200) but validation was max:255
- `kota`: varchar(100) but validation was max:50
- `negara`: varchar(100) but validation was max:50
- `telp`: varchar(15) but validation was max:20
- `t_updatetime`: varchar(30) but we sent DateTime object

**Solution**: Updated validation and data formatting in controller:

```php
// Updated validation
$validated = $request->validate([
    'kodebiroiso' => 'required|string|max:5|unique:legacy.mutu.ms_biroiso,kodebiroiso',
    'namabiroiso' => 'required|string|max:100',
    'alamat' => 'nullable|string|max:200',
    'kota' => 'nullable|string|max:100',
    'negara' => 'nullable|string|max:100',
    'telp' => 'nullable|string|max:15',
    'email' => 'nullable|email|max:100',
]);

// Format data properly
$username = Auth::user()->username ?? 'system';
if (strlen($username) > 30) {
    $username = substr($username, 0, 30);
}

$validated['t_username'] = $username;
$validated['t_ipaddress'] = substr($request->ip(), 0, 30);
$validated['t_updatetime'] = now()->format('Y-m-d H:i:s'); // String format
```

## Database Schema (Actual)

| Column       | Type    | Max Length | Nullable |
| ------------ | ------- | ---------- | -------- |
| kodebiroiso  | varchar | 5          | NO       |
| namabiroiso  | varchar | 100        | YES      |
| alamat       | varchar | 200        | YES      |
| kota         | varchar | 100        | YES      |
| negara       | varchar | 100        | YES      |
| telp         | varchar | 15         | YES      |
| email        | varchar | 100        | YES      |
| t_username   | varchar | 30         | YES      |
| t_ipaddress  | varchar | 30         | YES      |
| t_updatetime | varchar | 30         | YES      |

## Frontend Updates

Updated form validation in Vue component:

- Kode Badan: maxlength="5" (with helper text)
- Alamat: maxlength="200"
- Kota: maxlength="100"
- Negara: maxlength="100"
- Telepon: maxlength="15"

## Files Modified

1. `app/Http/Middleware/Authenticate.php` - Fixed redirect logic
2. `app/Http/Controllers/Api/BadanSertifikasiIsoController.php` - Updated validation & data formatting
3. `app/Models/BadanSertifikasiIso.php` - Added casts for t_updatetime
4. `resources/js/views/referensi/audit/BadanSertifikasiIsoList.vue` - Updated maxlength attributes

## Testing

After fixes:

1. ✅ List data works properly
2. ✅ Create new record works
3. ✅ Update record works
4. ✅ Delete record works
5. ✅ Search functionality works
6. ✅ Pagination works

## Commands Run

```bash
# Clear cache
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# Rebuild frontend
npm run build
```

## Status

✅ All issues resolved - Module fully functional
