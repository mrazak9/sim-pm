# Borang Akreditasi - Quick Reference Guide

## Quick Start

### 1. Database Setup (5 minutes)

```bash
# Execute migration script
psql -U postgres -d simmutunewver -f database_migration_borang.sql

# Verify tables
psql -U postgres -d simmutunewver -c "SELECT * FROM borang_mapping LIMIT 1;"
```

### 2. Laravel Setup (10 minutes)

```bash
# Copy files to Laravel project
cp laravel_models_BorangMapping.php app/Models/
cp laravel_models_BorangData.php app/Models/
cp laravel_controller_BorangController.php app/Http/Controllers/
cp laravel_views_*.blade.php resources/views/borang/types/

# Add routes to routes/web.php
# (Copy content from laravel_routes_borang.php)

# Update config/database.php with both connections
```

### 3. Test (5 minutes)

```bash
# Test model
php artisan tinker
>>> App\Models\BorangMapping::count();

# Test route
curl http://localhost:8000/borang/20241/3A/0220100/1
```

---

## Common Commands

### Database

```bash
# Connect to database
psql -U postgres -d simmutunewver

# Check tables
\dt borang_*

# Check data
SELECT * FROM borang_mapping;
SELECT * FROM borang_data;

# Backup
pg_dump -U postgres simmutunewver > backup.sql

# Restore
psql -U postgres -d simmutunewver < backup.sql
```

### Laravel

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Run migrations
php artisan migrate

# Test model
php artisan tinker

# List routes
php artisan route:list | grep borang

# Check logs
tail -f storage/logs/laravel.log
```

---

## API Quick Reference

### Display Form

```
GET /borang/20241/3A/0220100/1
```

### Save Data

```
POST /api/borang/store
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
GET /api/borang/data/20241/0220100
```

### Delete Data

```
DELETE /api/borang/20241/3A/0220100/1
```

### Copy from Previous Period

```
POST /api/borang/copy-from-previous-period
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
{
    "periodebanpt": "20241",
    "kodeunit": "0220100",
    "kodebanpt": "3A"
}
```

---

## Model Usage

### BorangMapping

```php
// Get mapping
$mapping = BorangMapping::where('kodebanpt', '3A')
                         ->where('nobutir', '1')
                         ->first();

// Check type
$mapping->isTextInput();      // true/false
$mapping->isRadioButton();    // true/false
$mapping->isInputTable();     // true/false
$mapping->isNoAnswer();       // true/false

// Get labels
$labels = $mapping->getColumnLabels();

// Get related data
$data = $mapping->borangData()->get();

// Scopes
BorangMapping::byEdition('3A')->get();
BorangMapping::byAnswerType('TB')->get();
BorangMapping::byCriteria('1')->get();
```

### BorangData

```php
// Get data
$data = BorangData::where('periodebanpt', '20241')
                   ->where('kodeunit', '0220100')
                   ->where('kodebanpt', '3A')
                   ->where('nobutir', '1')
                   ->first();

// Get columns
$columns = $data->getDataColumns();
$value = $data->getColumn('c1');

// Set column
$data->setColumn('c1', 'value')->save();

// Check if pulled
$data->wasPulled();
$data->markAsPulled()->save();

// Scopes
BorangData::byPeriod('20241')->get();
BorangData::byUnit('0220100')->get();
BorangData::byEdition('3A')->get();
BorangData::byCriteria('1')->get();
BorangData::byKey('20241', '0220100', '3A', '1')->first();
BorangData::byPeriodAndUnit('20241', '0220100')->get();
```

---

## View Usage

### Text Input

```blade
@include('borang.types.text_input', [
    'mapping' => $mapping,
    'data' => $data,
    'periodebanpt' => '20241',
    'kodebanpt' => '3A',
    'kodeunit' => '0220100',
    'nobutir' => '1'
])
```

### Radio Button

```blade
@include('borang.types.radio_button', [
    'mapping' => $mapping,
    'data' => $data,
    'pulledData' => $pulledData,
    'periodebanpt' => '20241',
    'kodebanpt' => '3A',
    'kodeunit' => '0220100',
    'nobutir' => '1'
])
```

### Input Table

```blade
@include('borang.types.input_table', [
    'mapping' => $mapping,
    'data' => $data,
    'pulledData' => $pulledData,
    'periodebanpt' => '20241',
    'kodebanpt' => '3A',
    'kodeunit' => '0220100',
    'nobutir' => '1'
])
```

### No Answer

```blade
@include('borang.types.no_answer', [
    'mapping' => $mapping,
    'nobutir' => '1'
])
```

---

## Troubleshooting

### Database Connection Error

```bash
# Check connection
php artisan tinker
>>> DB::connection('mutu')->getPdo();
>>> DB::connection('external')->getPdo();

# Check config
php artisan config:show database
```

### Model Not Found

```bash
# Clear cache
composer dump-autoload
php artisan cache:clear
```

### Route Not Found

```bash
# Clear route cache
php artisan route:clear

# List routes
php artisan route:list | grep borang
```

### View Not Found

```bash
# Clear view cache
php artisan view:clear

# Check path
ls -la resources/views/borang/types/
```

### Data Not Saving

```bash
# Check logs
tail -f storage/logs/laravel.log

# Test in tinker
php artisan tinker
>>> $data = new App\Models\BorangData();
>>> $data->fill([...])->save();
```

---

## Database Schema

### borang_mapping

```
id (PK)
kodebanpt (FK)
nobutir (FK)
tipejwbn (TB|RB|IT|NA)
c1_label - c20_label
source_query
source_table
is_complex (Y|N)
created_at
updated_at
```

### borang_data

```
id (PK)
periodebanpt (FK)
kodeunit (FK)
kodebanpt (FK)
nobutir (FK)
c1 - c20 (data columns)
t_pulltime
created_at
updated_at
```

---

## Input Types

| Type          | Code | Purpose                       | Example                          |
| ------------- | ---- | ----------------------------- | -------------------------------- |
| Text Box/Area | TB   | Manual text input             | Deskripsi PS, Visi Misi          |
| Radio Button  | RB   | Partial data pull + selection | Dosen status (Tetap/Tidak Tetap) |
| Input Table   | IT   | Full data pull display        | List of dosen with details       |
| No Answer     | NA   | Information only              | Parent criteria                  |

---

## Performance Tips

### 1. Use Eager Loading

```php
$data = BorangData::with('mapping')->get();
```

### 2. Cache Mapping

```php
$mapping = Cache::remember("mapping_{$kodebanpt}_{$nobutir}", 3600, function () {
    return BorangMapping::where('kodebanpt', $kodebanpt)
                        ->where('nobutir', $nobutir)
                        ->first();
});
```

### 3. Paginate Large Results

```php
$data = BorangData::where('periodebanpt', $periodebanpt)
                   ->paginate(50);
```

### 4. Use Indexes

```sql
CREATE INDEX idx_borang_data_periode_unit ON borang_data(periodebanpt, kodeunit);
```

---

## Security Tips

### 1. Validate Input

```php
$validated = $request->validate([
    'periodebanpt' => 'required|string|max:10',
    'data' => 'required|array',
]);
```

### 2. Protect Routes

```php
Route::middleware(['auth', 'verified'])->group(function () {
    // Routes here
});
```

### 3. Sanitize Output

```blade
{{ $mapping->c1_label }}  {{-- Auto-escaped --}}
```

### 4. Use CSRF Protection

```blade
@csrf
```

---

## File Locations

```
database_migration_borang.sql
laravel_models_BorangMapping.php → app/Models/BorangMapping.php
laravel_models_BorangData.php → app/Models/BorangData.php
laravel_controller_BorangController.php → app/Http/Controllers/BorangController.php
laravel_routes_borang.php → routes/borang.php (include in routes/web.php)
laravel_views_text_input.blade.php → resources/views/borang/types/text_input.blade.php
laravel_views_radio_button.blade.php → resources/views/borang/types/radio_button.blade.php
laravel_views_input_table.blade.php → resources/views/borang/types/input_table.blade.php
laravel_views_no_answer.blade.php → resources/views/borang/types/no_answer.blade.php
```

---

## Useful Links

- [Laravel Documentation](https://laravel.com/docs)
- [PostgreSQL Documentation](https://www.postgresql.org/docs/)
- [Blade Template Documentation](https://laravel.com/docs/blade)
- [Eloquent ORM Documentation](https://laravel.com/docs/eloquent)

---

## Support

For detailed information, refer to:

- `IMPLEMENTASI_BORANG_AKREDITASI.md` - Original design
- `LARAVEL_IMPLEMENTATION_GUIDE.md` - Step-by-step guide
- `IMPLEMENTATION_SUMMARY.md` - Project overview

---

**Last Updated:** December 2024  
**Version:** 1.0
