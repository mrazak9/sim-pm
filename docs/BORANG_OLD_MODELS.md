# Dokumentasi Models Borang Akreditasi Old

## 📋 Ringkasan

Dokumentasi lengkap untuk 3 models yang digunakan dalam sistem borang akreditasi old:

- `BorangMappingOld` - Konfigurasi butir
- `BorangDataOld` - Data hasil input
- `BorangSyncLogOld` - Log sinkronisasi

---

## 1. Model: BorangMappingOld

**Lokasi**: `app/Models/BorangMappingOld.php`  
**Tabel**: `borang_mapping_old`  
**Connection**: `legacy`

### Properti

```php
protected $connection = 'legacy';
protected $table = 'borang_mapping_old';
protected $primaryKey = 'id';
public $timestamps = true;
```

### Fillable Attributes

```php
'kodebanpt',      // Kode edisi borang
'nobutir',        // Nomor butir
'tipejwbn',       // Tipe jawaban (TB, RB, IT, NA)
'c1_label' - 'c20_label',  // Label untuk kolom data
'source_query',   // Query untuk tarik data
'source_table',   // Tabel sumber data
'is_complex',     // Y/N untuk query kompleks
'description',    // Deskripsi butir
'is_active',      // Y/N status aktif
```

### Methods

#### Relationships

```php
// Get semua borang data untuk mapping ini
$mapping->borangDataOlds();
```

#### Helper Methods

```php
// Get semua label kolom (c1-c20)
$labels = $mapping->getColumnLabels();
// Output: ['c1' => 'Deskripsi PS', 'c2' => 'Visi Misi', ...]

// Check apakah perlu tarik data
$needsPull = $mapping->requiresDataPulling();

// Check tipe jawaban
$mapping->isTextInput();      // true jika TB
$mapping->isRadioButton();    // true jika RB
$mapping->isInputTable();     // true jika IT
$mapping->isNoAnswer();       // true jika NA

// Get source query
$query = $mapping->getSourceQuery();
```

#### Scopes

```php
// Filter by edition
BorangMappingOld::byEdition('3A')->get();

// Filter by butir
BorangMappingOld::byButir('1')->get();

// Filter by answer type
BorangMappingOld::byAnswerType('RB')->get();

// Filter active only
BorangMappingOld::active()->get();

// Filter yang perlu tarik data
BorangMappingOld::requiresDataPulling()->get();
```

#### Static Methods

```php
// Get mapping untuk edition dan butir tertentu
$mapping = BorangMappingOld::getMapping('3A', '1');

// Get semua mapping untuk edition
$mappings = BorangMappingOld::getMappingsByEdition('3A');

// Get semua edition yang tersedia
$editions = BorangMappingOld::getAvailableEditions();

// Get tipe jawaban yang tersedia
$types = BorangMappingOld::getAvailableAnswerTypes();
// Output: ['TB' => 'Text Box / Text Area', 'RB' => 'Radio Button', ...]
```

### Contoh Penggunaan

```php
// Get mapping untuk butir 1 edisi 3A
$mapping = BorangMappingOld::getMapping('3A', '1');

// Check tipe jawaban
if ($mapping->isTextInput()) {
    // Tampilkan form text input
} elseif ($mapping->isRadioButton()) {
    // Tarik data dan tampilkan radio button
    $query = $mapping->getSourceQuery();
    $data = DB::connection('siakad')->select($query);
} elseif ($mapping->isInputTable()) {
    // Tarik data dan tampilkan tabel
    $query = $mapping->getSourceQuery();
    $data = DB::connection('siakad')->select($query);
}

// Get semua label
$labels = $mapping->getColumnLabels();
// Gunakan untuk generate form fields
```

---

## 2. Model: BorangDataOld

**Lokasi**: `app/Models/BorangDataOld.php`  
**Tabel**: `borang_data_old`  
**Connection**: `legacy`

### Properti

```php
protected $connection = 'legacy';
protected $table = 'borang_data_old';
protected $primaryKey = 'id';
public $timestamps = true;
```

### Fillable Attributes

```php
'periodebanpt',   // Periode akreditasi
'kodeunit',       // Kode unit kerja
'kodebanpt',      // Kode edisi borang
'nobutir',        // Nomor butir
'c1' - 'c20',     // Data hasil input/tarik
't_pulltime',     // Waktu data ditarik
'pulled_from',    // Sumber data yang ditarik
'notes',          // Catatan/keterangan
'created_by',     // User yang membuat
'updated_by',     // User yang update
```

### Methods

#### Relationships

```php
// Get mapping untuk data ini
$data->mapping();
```

#### Helper Methods

```php
// Get semua kolom data yang terisi
$columns = $data->getDataColumns();
// Output: ['c1' => 'Teknik Informatika', 'c2' => 'Menjadi unggul', ...]

// Get nilai kolom tertentu
$value = $data->getColumn('c1');

// Set nilai kolom tertentu
$data->setColumn('c1', 'Teknik Informatika');

// Check apakah data ditarik dari eksternal
$isPulled = $data->wasPulled();

// Mark data sebagai ditarik
$data->markAsPulled('sdm.ms_pegawai');

// Get data dengan label (formatted)
$formatted = $data->getFormattedData();
// Output: ['Deskripsi PS' => 'Teknik Informatika', 'Visi Misi' => 'Menjadi unggul', ...]
```

#### Scopes

```php
// Filter by periode
BorangDataOld::byPeriode('20241')->get();

// Filter by unit
BorangDataOld::byUnit('0220100')->get();

// Filter by edition
BorangDataOld::byEdition('3A')->get();

// Filter by butir
BorangDataOld::byButir('1')->get();

// Filter by periode dan unit
BorangDataOld::byPeriodeAndUnit('20241', '0220100')->get();

// Filter data yang sudah ditarik
BorangDataOld::pulled()->get();

// Filter data yang belum ditarik
BorangDataOld::notPulled()->get();
```

#### Static Methods

```php
// Get data untuk periode, unit, edition, dan butir tertentu
$data = BorangDataOld::getData('20241', '0220100', '3A', '1');

// Get semua data untuk periode dan unit
$dataList = BorangDataOld::getDataByPeriodeAndUnit('20241', '0220100');

// Get semua data untuk periode, unit, dan edition
$dataList = BorangDataOld::getDataByPeriodeUnitAndEdition('20241', '0220100', '3A');

// Delete semua data untuk periode dan unit
$deleted = BorangDataOld::deleteByPeriodeAndUnit('20241', '0220100');

// Delete semua data untuk periode, unit, dan edition
$deleted = BorangDataOld::deleteByPeriodeUnitAndEdition('20241', '0220100', '3A');

// Copy data dari periode sebelumnya
$copied = BorangDataOld::copyFromPreviousPeriode('20232', '20241', '0220100', '3A');
```

### Contoh Penggunaan

```php
// Get atau create data
$data = BorangDataOld::getData('20241', '0220100', '3A', '1');
if (!$data) {
    $data = new BorangDataOld([
        'periodebanpt' => '20241',
        'kodeunit' => '0220100',
        'kodebanpt' => '3A',
        'nobutir' => '1',
    ]);
}

// Set data
$data->setColumn('c1', 'Teknik Informatika')
     ->setColumn('c2', 'Menjadi unggul')
     ->save();

// Get formatted data dengan label
$formatted = $data->getFormattedData();
// Output: ['Deskripsi PS' => 'Teknik Informatika', 'Visi Misi' => 'Menjadi unggul']

// Mark sebagai ditarik dari eksternal
$data->markAsPulled('sdm.ms_pegawai')->save();

// Copy dari periode sebelumnya
$copied = BorangDataOld::copyFromPreviousPeriode('20232', '20241', '0220100', '3A');
```

---

## 3. Model: BorangSyncLogOld

**Lokasi**: `app/Models/BorangSyncLogOld.php`  
**Tabel**: `borang_sync_log_old`  
**Connection**: `legacy`

### Properti

```php
protected $connection = 'legacy';
protected $table = 'borang_sync_log_old';
protected $primaryKey = 'id';
public $timestamps = true;
```

### Fillable Attributes

```php
'periodebanpt',      // Periode akreditasi
'kodeunit',          // Kode unit kerja (null = all)
'kodebanpt',         // Kode edisi borang (null = all)
'nobutir',           // Nomor butir (null = all)
'sync_type',         // Tipe sinkronisasi
'source_table',      // Tabel sumber data
'status',            // Status (pending, running, success, failed)
'total_records',     // Total records
'synced_records',    // Records berhasil
'failed_records',    // Records gagal
'skipped_records',   // Records di-skip
'error_message',     // Pesan error
'error_details',     // Detail error
'duration_seconds',  // Durasi sinkronisasi
'query_executed',    // Query yang dijalankan
'triggered_by',      // User atau system
'triggered_from',    // Dari mana sync di-trigger
'started_at',        // Waktu mulai
'completed_at',      // Waktu selesai
```

### Methods

#### Helper Methods

```php
// Get status label
$label = $log->getStatusLabel();
// Output: 'Success', 'Failed', 'Running', 'Pending'

// Get sync type label
$label = $log->getSyncTypeLabel();
// Output: 'Pull Data', 'Push Data', 'Copy Data', 'Delete Data'

// Check apakah sync berhasil
$success = $log->isSuccessful();

// Check apakah ada error
$hasError = $log->hasErrors();

// Get success rate percentage
$rate = $log->getSuccessRate();
// Output: 95.5 (percentage)

// Get formatted duration
$duration = $log->getFormattedDuration();
// Output: '2m 30s' atau '45s'
```

#### Status Management Methods

```php
// Mark sync sebagai started
$log->markAsStarted()->save();

// Mark sync sebagai completed
$log->markAsCompleted()->save();

// Mark sync sebagai failed
$log->markAsFailed('Connection timeout', 'Database unreachable')->save();
```

#### Scopes

```php
// Filter by periode
BorangSyncLogOld::byPeriode('20241')->get();

// Filter by unit
BorangSyncLogOld::byUnit('0220100')->get();

// Filter by edition
BorangSyncLogOld::byEdition('3A')->get();

// Filter by butir
BorangSyncLogOld::byButir('1')->get();

// Filter by status
BorangSyncLogOld::byStatus('success')->get();

// Filter by sync type
BorangSyncLogOld::bySyncType('pull')->get();

// Filter successful syncs
BorangSyncLogOld::successful()->get();

// Filter failed syncs
BorangSyncLogOld::failed()->get();

// Filter recent (last 7 days)
BorangSyncLogOld::recent(7)->get();
```

#### Static Methods

```php
// Get latest sync log
$log = BorangSyncLogOld::getLatestSync('20241', '0220100', '3A');

// Get sync logs untuk periode dan unit
$logs = BorangSyncLogOld::getSyncLogs('20241', '0220100', 50);

// Get sync statistics
$stats = BorangSyncLogOld::getSyncStatistics('20241');
// Output: {
//   total_syncs: 10,
//   successful_syncs: 8,
//   failed_syncs: 2,
//   total_records_synced: 1000,
//   total_records_successful: 950,
//   total_records_failed: 50,
//   avg_duration: 45.5
// }

// Get available sync types
$types = BorangSyncLogOld::getAvailableSyncTypes();

// Get available statuses
$statuses = BorangSyncLogOld::getAvailableStatuses();
```

### Contoh Penggunaan

```php
// Create sync log
$log = new BorangSyncLogOld([
    'periodebanpt' => '20241',
    'kodeunit' => '0220100',
    'kodebanpt' => '3A',
    'sync_type' => 'pull',
    'source_table' => 'sdm.ms_pegawai',
    'triggered_by' => auth()->user()->id,
    'triggered_from' => 'API',
]);

// Mark sebagai started
$log->markAsStarted()->save();

try {
    // Do sync...
    $log->synced_records = 100;
    $log->total_records = 100;
    $log->failed_records = 0;

    // Mark sebagai completed
    $log->markAsCompleted()->save();
} catch (\Exception $e) {
    // Mark sebagai failed
    $log->markAsFailed($e->getMessage(), $e->getTraceAsString())->save();
}

// Get latest sync
$latestSync = BorangSyncLogOld::getLatestSync('20241', '0220100', '3A');
if ($latestSync->isSuccessful()) {
    // Sync berhasil
}

// Get statistics
$stats = BorangSyncLogOld::getSyncStatistics('20241');
echo "Success rate: {$stats->total_records_successful}/{$stats->total_records_synced}";
```

---

## 🔗 Relationships

### BorangMappingOld → BorangDataOld

```php
// One-to-Many relationship
$mapping->borangDataOlds();  // Get semua data untuk mapping ini
```

### BorangDataOld → BorangMappingOld

```php
// Belongs-To relationship
$data->mapping();  // Get mapping untuk data ini
```

---

## 📊 Casting

### BorangMappingOld

```php
'is_active' => 'boolean'  // Cast ke boolean
```

### BorangDataOld

```php
't_pulltime' => 'datetime'
'created_at' => 'datetime'
'updated_at' => 'datetime'
```

### BorangSyncLogOld

```php
'started_at' => 'datetime'
'completed_at' => 'datetime'
'created_at' => 'datetime'
'updated_at' => 'datetime'
'total_records' => 'integer'
'synced_records' => 'integer'
'failed_records' => 'integer'
'skipped_records' => 'integer'
'duration_seconds' => 'integer'
```

---

## 🎯 Best Practices

### 1. Selalu gunakan connection 'legacy'

```php
// ✓ Correct
$data = BorangDataOld::where(...)->get();

// ✗ Wrong - akan query database default
// DB::table('borang_data_old')->get();
```

### 2. Gunakan scopes untuk filtering

```php
// ✓ Good
$data = BorangDataOld::byPeriode('20241')
    ->byUnit('0220100')
    ->get();

// ✗ Less readable
$data = BorangDataOld::where('periodebanpt', '20241')
    ->where('kodeunit', '0220100')
    ->get();
```

### 3. Gunakan static methods untuk operasi umum

```php
// ✓ Good
$data = BorangDataOld::getData('20241', '0220100', '3A', '1');

// ✗ More verbose
$data = BorangDataOld::where('periodebanpt', '20241')
    ->where('kodeunit', '0220100')
    ->where('kodebanpt', '3A')
    ->where('nobutir', '1')
    ->first();
```

### 4. Gunakan helper methods untuk manipulasi data

```php
// ✓ Good
$data->setColumn('c1', 'value')
     ->setColumn('c2', 'value')
     ->markAsPulled('source')
     ->save();

// ✗ Less clean
$data->c1 = 'value';
$data->c2 = 'value';
$data->t_pulltime = now();
$data->pulled_from = 'source';
$data->save();
```

---

## 📝 Contoh Query Kompleks

### Get data dengan mapping info

```php
$data = BorangDataOld::byPeriode('20241')
    ->byUnit('0220100')
    ->with('mapping')
    ->get();

foreach ($data as $item) {
    $mapping = $item->mapping;
    $labels = $mapping->getColumnLabels();
    $formatted = $item->getFormattedData();
}
```

### Get sync statistics dengan filter

```php
$stats = BorangSyncLogOld::byPeriode('20241')
    ->byStatus('success')
    ->selectRaw('
        COUNT(*) as total,
        SUM(synced_records) as total_synced,
        AVG(duration_seconds) as avg_duration
    ')
    ->first();
```

### Copy data dengan validation

```php
$source = BorangDataOld::getData('20232', '0220100', '3A', '1');
if ($source) {
    $copied = BorangDataOld::copyFromPreviousPeriode('20232', '20241', '0220100', '3A');
    BorangSyncLogOld::create([
        'periodebanpt' => '20241',
        'kodeunit' => '0220100',
        'kodebanpt' => '3A',
        'sync_type' => 'copy',
        'status' => 'success',
        'synced_records' => $copied,
        'total_records' => $copied,
    ]);
}
```

---

**Versi**: 1.0  
**Tanggal**: 22 Desember 2024  
**Status**: Complete
