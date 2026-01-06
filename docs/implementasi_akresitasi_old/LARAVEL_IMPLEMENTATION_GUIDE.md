# Laravel Implementation Guide - Borang Akreditasi

## Overview

This guide provides step-by-step instructions for implementing the new borang akreditasi system in Laravel. The implementation replaces 50+ database tables and 18 helper classes with a clean, scalable architecture using 2 new tables and a generic controller.

---

## Phase 1: Database Setup

### Step 1.1: Create Database Tables

Execute the SQL migration script to create the new tables:

```bash
# File: database_migration_borang.sql
# Execute in PostgreSQL database: simmutunewver

psql -U postgres -d simmutunewver -f database_migration_borang.sql
```

**Tables Created:**

- `borang_mapping` - Configuration/metadata for each criteria
- `borang_data` - Data storage for all criteria (replaces 50+ tables)

### Step 1.2: Verify Tables

```sql
-- Check borang_mapping table
SELECT * FROM borang_mapping;

-- Check borang_data table
SELECT * FROM borang_data;

-- Check indexes
SELECT * FROM pg_indexes WHERE tablename IN ('borang_mapping', 'borang_data');
```

---

## Phase 2: Laravel Project Setup

### Step 2.1: Create Laravel Models

Copy the model files to your Laravel project:

```bash
# Copy BorangMapping model
cp laravel_models_BorangMapping.php app/Models/BorangMapping.php

# Copy BorangData model
cp laravel_models_BorangData.php app/Models/BorangData.php
```

### Step 2.2: Create Laravel Controller

Copy the controller file:

```bash
# Copy BorangController
cp laravel_controller_BorangController.php app/Http/Controllers/BorangController.php
```

### Step 2.3: Setup Routes

Add routes to your Laravel application:

```bash
# Option 1: Add to routes/web.php
# Copy content from laravel_routes_borang.php

# Option 2: Create separate routes file
cp laravel_routes_borang.php routes/borang.php

# Then include in routes/web.php:
# require base_path('routes/borang.php');
```

### Step 2.4: Create Views

Create the view directory and copy view files:

```bash
# Create views directory
mkdir -p resources/views/borang/types

# Copy view files
cp laravel_views_text_input.blade.php resources/views/borang/types/text_input.blade.php
cp laravel_views_radio_button.blade.php resources/views/borang/types/radio_button.blade.php
cp laravel_views_input_table.blade.php resources/views/borang/types/input_table.blade.php
cp laravel_views_no_answer.blade.php resources/views/borang/types/no_answer.blade.php
```

---

## Phase 3: Database Configuration

### Step 3.1: Configure Database Connections

Update `config/database.php` to include connections for both databases:

```php
'connections' => [
    'mutu' => [
        'driver' => 'pgsql',
        'host' => '10.10.1.55',
        'port' => '5432',
        'database' => 'simmutunewver',
        'username' => 'postgres',
        'password' => 'dblocal@#2025',
        'charset' => 'utf8',
        'prefix' => '',
        'schema' => 'public',
        'sslmode' => 'prefer',
    ],

    'external' => [
        'driver' => 'pgsql',
        'host' => '10.10.1.55',
        'port' => '5432',
        'database' => 'siakad_fix2025',
        'username' => 'postgres',
        'password' => 'dblocal@#2025',
        'charset' => 'utf8',
        'prefix' => '',
        'schema' => 'public',
        'sslmode' => 'prefer',
    ],
],
```

### Step 3.2: Set Default Connection

In `config/database.php`, set the default connection:

```php
'default' => env('DB_CONNECTION', 'mutu'),
```

### Step 3.3: Update .env File

```env
DB_CONNECTION=mutu
DB_HOST=10.10.1.55
DB_PORT=5432
DB_DATABASE=simmutunewver
DB_USERNAME=postgres
DB_PASSWORD=dblocal@#2025

# External database (for data pulling)
DB_EXTERNAL_HOST=10.10.1.55
DB_EXTERNAL_PORT=5432
DB_EXTERNAL_DATABASE=siakad_fix2025
DB_EXTERNAL_USERNAME=postgres
DB_EXTERNAL_PASSWORD=dblocal@#2025
```

---

## Phase 4: Populate Mapping Data

### Step 4.1: Migrate Data from Old System

Create a migration script to extract mapping data from existing helper classes:

```php
// database/migrations/2024_01_XX_populate_borang_mapping.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class PopulateBorangMapping extends Migration
{
    public function up()
    {
        // Example: Insert mapping for edition 3A
        DB::table('borang_mapping')->insert([
            [
                'kodebanpt' => '3A',
                'nobutir' => '1',
                'tipejwbn' => 'TB',
                'c1_label' => 'Deskripsi Program Studi',
                'c2_label' => 'Visi Misi',
                'source_query' => null,
                'source_table' => null,
                'is_complex' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kodebanpt' => '3A',
                'nobutir' => '2',
                'tipejwbn' => 'RB',
                'c1_label' => 'Nama Dosen',
                'c2_label' => 'Status',
                'c3_label' => 'NIDN',
                'c4_label' => 'Tetap',
                'c5_label' => 'Tidak Tetap',
                'source_query' => 'SELECT nama, nidn FROM siakad_fix2025.ms_pegawai WHERE status = \'Aktif\'',
                'source_table' => 'ms_pegawai',
                'is_complex' => 'N',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // ... more mappings
        ]);
    }

    public function down()
    {
        DB::table('borang_mapping')->truncate();
    }
}
```

Run the migration:

```bash
php artisan migrate
```

### Step 4.2: Verify Mapping Data

```bash
# Check mapping data
php artisan tinker
>>> App\Models\BorangMapping::all();
```

---

## Phase 5: Testing

### Step 5.1: Test Model Relationships

```bash
php artisan tinker

# Test BorangMapping
>>> $mapping = App\Models\BorangMapping::where('kodebanpt', '3A')->where('nobutir', '1')->first();
>>> $mapping->getColumnLabels();

# Test BorangData
>>> $data = App\Models\BorangData::where('periodebanpt', '20241')->first();
>>> $data->getDataColumns();
```

### Step 5.2: Test Controller Methods

```bash
# Test showing form
GET /borang/20241/3A/0220100/1

# Test storing data
POST /api/borang/store
{
    "periodebanpt": "20241",
    "kodebanpt": "3A",
    "kodeunit": "0220100",
    "nobutir": "1",
    "data": {
        "c1": "Teknik Informatika",
        "c2": "Menjadi unggul"
    }
}

# Test retrieving data
GET /api/borang/data/20241/0220100

# Test copying from previous period
POST /api/borang/copy-from-previous-period
{
    "from_periode": "20232",
    "to_periode": "20241",
    "kodeunit": "0220100",
    "kodebanpt": "3A"
}

# Test deleting data
DELETE /api/borang/20241/3A/0220100/1

# Test deleting all
DELETE /api/borang/delete-all
{
    "periodebanpt": "20241",
    "kodeunit": "0220100",
    "kodebanpt": "3A"
}
```

### Step 5.3: Test Data Pulling

```bash
# Test pulling data from external database
php artisan tinker

>>> $mapping = App\Models\BorangMapping::where('tipejwbn', 'RB')->first();
>>> $query = $mapping->source_query;
>>> DB::connection('external')->select(DB::raw($query));
```

---

## Phase 6: Integration with Existing System

### Step 6.1: Create Bridge Controller (Optional)

If you need to maintain compatibility with the old PHP system:

```php
// app/Http/Controllers/BorangBridgeController.php

namespace App\Http\Controllers;

use App\Models\BorangData;
use Illuminate\Http\Request;

class BorangBridgeController extends Controller
{
    /**
     * Get borang data in old format for PHP compatibility
     */
    public function getOldFormat($periodebanpt, $kodeunit, $kodebanpt)
    {
        $data = BorangData::where('periodebanpt', $periodebanpt)
                          ->where('kodeunit', $kodeunit)
                          ->where('kodebanpt', $kodebanpt)
                          ->get();

        // Convert to old table format if needed
        return response()->json($data);
    }
}
```

### Step 6.2: Update Old PHP System (Optional)

If running in parallel, update the old PHP system to read from new tables:

```php
// In old PHP system
$conn = Query::connect();

// Query new borang_data table instead of pk_lam_*_detail
$query = "SELECT * FROM borang_data WHERE periodebanpt = ? AND kodeunit = ? AND kodebanpt = ?";
$result = $conn->Execute($query, [$periodebanpt, $kodeunit, $kodebanpt]);
```

---

## Phase 7: Deployment

### Step 7.1: Pre-Deployment Checklist

- [ ] Database tables created and verified
- [ ] Models created and tested
- [ ] Controller created and tested
- [ ] Routes configured
- [ ] Views created
- [ ] Database connections configured
- [ ] Mapping data populated
- [ ] All tests passing
- [ ] Error logging configured
- [ ] Backup of old data created

### Step 7.2: Deployment Steps

```bash
# 1. Pull latest code
git pull origin main

# 2. Install dependencies
composer install

# 3. Run migrations
php artisan migrate

# 4. Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# 5. Optimize
php artisan optimize

# 6. Test endpoints
curl http://your-app.local/borang/20241/3A/0220100/1
```

### Step 7.3: Post-Deployment Verification

```bash
# Check database tables
php artisan tinker
>>> DB::table('borang_mapping')->count();
>>> DB::table('borang_data')->count();

# Check routes
php artisan route:list | grep borang

# Check logs
tail -f storage/logs/laravel.log
```

---

## Phase 8: Data Migration from Old System

### Step 8.1: Create Migration Script

```php
// database/migrations/2024_01_XX_migrate_old_borang_data.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MigrateOldBorangData extends Migration
{
    public function up()
    {
        // Example: Migrate data from old pk_lam_1_detail table
        $oldData = DB::connection('mutu')
                     ->table('pk_lam_1_detail')
                     ->get();

        foreach ($oldData as $row) {
            DB::table('borang_data')->insert([
                'periodebanpt' => $row->periodebanpt,
                'kodeunit' => $row->kodeunit,
                'kodebanpt' => '3A',  // Map to correct edition
                'nobutir' => $row->nobutir,
                'c1' => $row->c1,
                'c2' => $row->c2,
                // ... map all columns
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        DB::table('borang_data')->truncate();
    }
}
```

### Step 8.2: Run Migration

```bash
php artisan migrate
```

---

## File Structure

```
laravel-project/
├── app/
│   ├── Models/
│   │   ├── BorangMapping.php
│   │   └── BorangData.php
│   └── Http/
│       └── Controllers/
│           └── BorangController.php
├── resources/
│   └── views/
│       └── borang/
│           └── types/
│               ├── text_input.blade.php
│               ├── radio_button.blade.php
│               ├── input_table.blade.php
│               └── no_answer.blade.php
├── routes/
│   └── borang.php
├── database/
│   └── migrations/
│       ├── 2024_01_XX_create_borang_tables.php
│       ├── 2024_01_XX_populate_borang_mapping.php
│       └── 2024_01_XX_migrate_old_borang_data.php
└── config/
    └── database.php
```

---

## API Endpoints

### Display Form

```
GET /borang/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}
```

### Store Data

```
POST /api/borang/store
Content-Type: application/json

{
    "periodebanpt": "20241",
    "kodebanpt": "3A",
    "kodeunit": "0220100",
    "nobutir": "1",
    "data": {
        "c1": "value1",
        "c2": "value2"
    }
}
```

### Get Data

```
GET /api/borang/data/{periodebanpt}/{kodeunit}
```

### Delete Data

```
DELETE /api/borang/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}
```

### Copy from Previous Period

```
POST /api/borang/copy-from-previous-period
Content-Type: application/json

{
    "from_periode": "20232",
    "to_periode": "20241",
    "kodeunit": "0220100",
    "kodebanpt": "3A"
}
```

### Delete All

```
DELETE /api/borang/delete-all
Content-Type: application/json

{
    "periodebanpt": "20241",
    "kodeunit": "0220100",
    "kodebanpt": "3A"
}
```

---

## Troubleshooting

### Issue: Database Connection Error

**Solution:**

```bash
# Check database configuration
php artisan config:show database

# Test connection
php artisan tinker
>>> DB::connection('mutu')->getPdo();
>>> DB::connection('external')->getPdo();
```

### Issue: Model Not Found

**Solution:**

```bash
# Clear cache
php artisan cache:clear

# Regenerate autoloader
composer dump-autoload
```

### Issue: Route Not Found

**Solution:**

```bash
# Clear route cache
php artisan route:clear

# List routes
php artisan route:list | grep borang
```

### Issue: View Not Found

**Solution:**

```bash
# Check view path
php artisan view:clear

# Verify view files exist
ls -la resources/views/borang/types/
```

---

## Performance Optimization

### Step 1: Add Database Indexes

```sql
-- Already included in migration script
CREATE INDEX idx_borang_mapping_kodebanpt ON borang_mapping(kodebanpt);
CREATE INDEX idx_borang_mapping_nobutir ON borang_mapping(nobutir);
CREATE INDEX idx_borang_data_periode_unit ON borang_data(periodebanpt, kodeunit);
CREATE INDEX idx_borang_data_butir ON borang_data(kodebanpt, nobutir);
```

### Step 2: Enable Query Caching

```php
// config/cache.php
'default' => env('CACHE_DRIVER', 'redis'),

// In controller
$mapping = Cache::remember("borang_mapping_{$kodebanpt}_{$nobutir}", 3600, function () use ($kodebanpt, $nobutir) {
    return BorangMapping::where('kodebanpt', $kodebanpt)
                        ->where('nobutir', $nobutir)
                        ->first();
});
```

### Step 3: Optimize Queries

```php
// Use eager loading
$data = BorangData::with('mapping')
                   ->where('periodebanpt', $periodebanpt)
                   ->where('kodeunit', $kodeunit)
                   ->get();
```

---

## Security Considerations

### Step 1: Validate Input

```php
// Already implemented in controller
$validated = $request->validate([
    'periodebanpt' => 'required|string|max:10',
    'kodeunit' => 'required|string|max:10',
    'kodebanpt' => 'required|string|max:7',
    'nobutir' => 'required|string|max:10',
    'data' => 'required|array',
]);
```

### Step 2: Protect Routes

```php
// Add authorization middleware
Route::middleware(['auth', 'verified', 'can:edit-borang'])->group(function () {
    // Routes here
});
```

### Step 3: Sanitize Output

```blade
{{-- In Blade templates --}}
{{ $mapping->c1_label }}  {{-- Automatically escaped --}}
{!! $mapping->c1_label !!}  {{-- Only if trusted --}}
```

---

## Monitoring & Logging

### Step 1: Enable Logging

```php
// config/logging.php
'channels' => [
    'borang' => [
        'driver' => 'single',
        'path' => storage_path('logs/borang.log'),
        'level' => 'debug',
    ],
],
```

### Step 2: Log Important Events

```php
// In controller
Log::channel('borang')->info('Borang data stored', [
    'periodebanpt' => $periodebanpt,
    'kodeunit' => $kodeunit,
    'kodebanpt' => $kodebanpt,
    'nobutir' => $nobutir,
]);
```

### Step 3: Monitor Performance

```bash
# Check slow queries
php artisan tinker
>>> DB::enableQueryLog();
>>> // Run queries
>>> DB::getQueryLog();
```

---

## Support & Documentation

For more information, refer to:

- [Laravel Documentation](https://laravel.com/docs)
- [PostgreSQL Documentation](https://www.postgresql.org/docs/)
- [Implementation Plan](IMPLEMENTASI_BORANG_AKREDITASI.md)

---

**Version:** 1.0  
**Last Updated:** 2024  
**Status:** Ready for Implementation
