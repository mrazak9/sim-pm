# Design Document: Pivot Table Periode-Butir dan Sync Data SIAKAD

## Overview

Dokumen ini menjelaskan desain teknis untuk implementasi dua fitur utama:

1. **Pivot Table System**: Mengubah relasi butir-periode dari one-to-many menjadi many-to-many menggunakan tabel `periode_butirs`
2. **SIAKAD Data Sync**: Sistem sync data otomatis dari database eksternal (SIAKAD) ke database lokal dengan field mapping transformation

### Key Design Principles

- **Read-Only External DB**: Database eksternal (SIAKAD, legacy, gate) hanya dibaca, tidak pernah dimodifikasi
- **Local DB Only Writes**: Semua operasi write hanya dilakukan di database lokal (sim_pm)
- **Atomic Transactions**: Sync menggunakan database transaction untuk data consistency
- **Flexible Mapping**: Field mapping dikonfigurasi di metadata, mudah diubah tanpa code change
- **Performance First**: Batch operations dan optimized queries untuk performa optimal

## Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         SYSTEM ARCHITECTURE                              │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  ┌──────────────────────────────────────────────────────────────────┐  │
│  │                    FRONTEND (Vue.js)                              │  │
│  ├──────────────────────────────────────────────────────────────────┤  │
│  │  - ImportButirModal.vue                                           │  │
│  │  - PeriodeAkreditasiDetail.vue                                    │  │
│  │  - PengisianButirForm.vue                                         │  │
│  │  - SyncDataButton.vue                                             │  │
│  │  - DataSourceConfigTab.vue (Template Builder)                     │  │
│  └────────────────────────┬─────────────────────────────────────────┘  │
│                           │ HTTP/JSON                                   │
│                           ▼                                             │
│  ┌──────────────────────────────────────────────────────────────────┐  │
│  │                    API LAYER (Laravel)                            │  │
│  ├──────────────────────────────────────────────────────────────────┤  │
│  │  - PeriodeAkreditasiController                                    │  │
│  │  - ButirAkreditasiController                                      │  │
│  │  - DataSyncController                                             │  │
│  │  - DataSourceController                                           │  │
│  └────────────────────────┬─────────────────────────────────────────┘  │
│                           │                                             │
│                           ▼                                             │
│  ┌──────────────────────────────────────────────────────────────────┐  │
│  │                    SERVICE LAYER                                  │  │
│  ├──────────────────────────────────────────────────────────────────┤  │
│  │  - PeriodeAkreditasiService                                       │  │
│  │  - ButirDataProviderService (Read External DB)                    │  │
│  │  - ButirDataSyncService (Write Local DB)                          │  │
│  └────────────┬─────────────────────────────┬────────────────────────┘  │
│               │                             │                           │
│               │ Read-Only                   │ Read-Write                │
│               ▼                             ▼                           │
│  ┌─────────────────────────┐  ┌──────────────────────────────────────┐ │
│  │  EXTERNAL DATABASES     │  │  LOCAL DATABASE (sim_pm)             │ │
│  │  (Read-Only)            │  │  (Read-Write)                        │ │
│  ├─────────────────────────┤  ├──────────────────────────────────────┤ │
│  │  - siakad               │  │  - periode_butirs (pivot)            │ │
│  │  - legacy               │  │  - butir_data                        │ │
│  │  - gate                 │  │  - data_sync_logs                    │ │
│  │  - mutu                 │  │  - butir_akreditasis                 │ │
│  │                         │  │  - periode_akreditasis               │ │
│  │  ❌ NO WRITE ACCESS     │  │  ✅ FULL ACCESS                      │ │
│  └─────────────────────────┘  └──────────────────────────────────────┘ │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

## Components and Interfaces

### 1. Database Layer

#### 1.1 Pivot Table: `periode_butirs`

**Purpose**: Menghubungkan periode akreditasi dengan butir akreditasi (many-to-many)

**Schema**:

```sql
CREATE TABLE periode_butirs (
    id BIGSERIAL PRIMARY KEY,
    periode_akreditasi_id BIGINT NOT NULL,
    butir_akreditasi_id BIGINT NOT NULL,
    urutan INTEGER NOT NULL DEFAULT 0,
    is_active BOOLEAN NOT NULL DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (periode_akreditasi_id)
        REFERENCES periode_akreditasis(id) ON DELETE CASCADE,
    FOREIGN KEY (butir_akreditasi_id)
        REFERENCES butir_akreditasis(id) ON DELETE CASCADE,

    UNIQUE (periode_akreditasi_id, butir_akreditasi_id)
);

CREATE INDEX idx_periode_butirs_periode ON periode_butirs(periode_akreditasi_id);
CREATE INDEX idx_periode_butirs_butir ON periode_butirs(butir_akreditasi_id);
CREATE INDEX idx_periode_butirs_active ON periode_butirs(is_active);
```

#### 1.2 Sync Logging Table: `data_sync_logs`

**Purpose**: Tracking history sync data dari SIAKAD

**Schema**:

```sql
CREATE TABLE data_sync_logs (
    id BIGSERIAL PRIMARY KEY,
    pengisian_butir_id BIGINT NOT NULL,
    data_source_type VARCHAR(50) NOT NULL,
    sync_at TIMESTAMP NOT NULL,
    synced_by BIGINT NOT NULL,
    records_fetched INTEGER DEFAULT 0,
    records_inserted INTEGER DEFAULT 0,
    records_updated INTEGER DEFAULT 0,
    records_unchanged INTEGER DEFAULT 0,
    status VARCHAR(20) DEFAULT 'success',
    error_message TEXT,
    metadata JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (pengisian_butir_id)
        REFERENCES pengisian_butirs(id) ON DELETE CASCADE,
    FOREIGN KEY (synced_by)
        REFERENCES users(id)
);

CREATE INDEX idx_data_sync_logs_pengisian ON data_sync_logs(pengisian_butir_id);
CREATE INDEX idx_data_sync_logs_type ON data_sync_logs(data_source_type);
CREATE INDEX idx_data_sync_logs_status ON data_sync_logs(status);
```

#### 1.3 Modified Table: `butir_akreditasis`

**Changes**:

- Add column `instrumen_id` (FK to instrumen_akreditasis)
- Remove column `periode_akreditasi_id` (moved to pivot)
- Remove column `template_id` (no longer needed)

**Migration**:

```sql
-- Add instrumen_id
ALTER TABLE butir_akreditasis
ADD COLUMN instrumen_id BIGINT,
ADD FOREIGN KEY (instrumen_id)
    REFERENCES instrumen_akreditasis(id);

-- Remove old columns (after data migration)
ALTER TABLE butir_akreditasis
DROP COLUMN IF EXISTS periode_akreditasi_id,
DROP COLUMN IF EXISTS template_id;
```

### 2. Model Layer

#### 2.1 PeriodeButir Model

**File**: `app/Models/PeriodeButir.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodeButir extends Model
{
    protected $table = 'periode_butirs';

    protected $fillable = [
        'periode_akreditasi_id',
        'butir_akreditasi_id',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    // Relationships
    public function periodeAkreditasi(): BelongsTo
    {
        return $this->belongsTo(PeriodeAkreditasi::class);
    }

    public function butirAkreditasi(): BelongsTo
    {
        return $this->belongsTo(ButirAkreditasi::class);
    }
}
```

#### 2.2 Updated ButirAkreditasi Model

**File**: `app/Models/ButirAkreditasi.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ButirAkreditasi extends Model
{
    protected $table = 'butir_akreditasis';

    protected $fillable = [
        'instrumen_id',
        'kode',
        'nama',
        'deskripsi',
        'kategori',
        'bobot',
        'parent_id',
        'urutan',
        'is_mandatory',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_mandatory' => 'boolean',
        'bobot' => 'decimal:2',
    ];

    // Relationships
    public function instrumen(): BelongsTo
    {
        return $this->belongsTo(InstrumenAkreditasi::class, 'instrumen_id');
    }

    public function periodes(): BelongsToMany
    {
        return $this->belongsToMany(
            PeriodeAkreditasi::class,
            'periode_butirs',
            'butir_akreditasi_id',
            'periode_akreditasi_id'
        )
        ->withPivot(['urutan', 'is_active'])
        ->withTimestamps()
        ->orderByPivot('urutan');
    }

    public function columnMappings(): HasMany
    {
        return $this->hasMany(ButirColumnMapping::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ButirAkreditasi::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ButirAkreditasi::class, 'parent_id');
    }

    // Accessors
    public function getDataSourceAttribute()
    {
        return $this->metadata['data_source'] ?? null;
    }

    public function hasDataSource(): bool
    {
        $dataSource = $this->data_source;
        return $dataSource && ($dataSource['enabled'] ?? false);
    }
}
```

#### 2.3 Updated PeriodeAkreditasi Model

**File**: `app/Models/PeriodeAkreditasi.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PeriodeAkreditasi extends Model
{
    protected $table = 'periode_akreditasis';

    // ... existing code ...

    // New relationship
    public function butirs(): BelongsToMany
    {
        return $this->belongsToMany(
            ButirAkreditasi::class,
            'periode_butirs',
            'periode_akreditasi_id',
            'butir_akreditasi_id'
        )
        ->withPivot(['urutan', 'is_active'])
        ->withTimestamps()
        ->orderByPivot('urutan');
    }

    public function activeButirs(): BelongsToMany
    {
        return $this->butirs()->wherePivot('is_active', true);
    }
}
```

#### 2.4 DataSyncLog Model

**File**: `app/Models/DataSyncLog.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataSyncLog extends Model
{
    protected $table = 'data_sync_logs';

    protected $fillable = [
        'pengisian_butir_id',
        'data_source_type',
        'sync_at',
        'synced_by',
        'records_fetched',
        'records_inserted',
        'records_updated',
        'records_unchanged',
        'status',
        'error_message',
        'metadata',
    ];

    protected $casts = [
        'sync_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function pengisianButir(): BelongsTo
    {
        return $this->belongsTo(PengisianButir::class);
    }

    public function syncedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'synced_by');
    }
}
```

## Data Models

### Data Source Configuration Structure

Stored in `butir_akreditasis.metadata` JSON column:

```json
{
  "form_config": {
    "type": "table",
    "label": "Data Dosen Tetap Program Studi",
    "columns": [
      {
        "name": "nip",
        "label": "NIP/NIDN",
        "type": "text",
        "width": "12%",
        "required": true
      },
      {
        "name": "nama",
        "label": "Nama Dosen",
        "type": "text",
        "width": "20%"
      }
    ]
  },
  "data_source": {
    "enabled": true,
    "type": "dosen_per_prodi",
    "connection": "siakad",
    "description": "Data Dosen Tetap dari SIAKAD",
    "filters": {
      "by_prodi": true,
      "status": "aktif",
      "tipe_pegawai": ["D", "AD"]
    },
    "field_mapping": {
      "nip": "nip",
      "nama": "namalengkap",
      "pendidikan": "namapendidikan",
      "jabfung": "jabatanfungsional"
    },
    "sync_options": {
      "mode": "merge",
      "identifier": "nip",
      "allow_manual_add": true,
      "allow_edit": true,
      "allow_delete": true
    }
  }
}
```

### Field Mapping Transformation Flow

```
┌─────────────────────────────────────────────────────────────────────┐
│                   FIELD MAPPING TRANSFORMATION                       │
├─────────────────────────────────────────────────────────────────────┤
│                                                                      │
│  Step 1: Query SIAKAD (Read-Only)                                   │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │  SELECT                                                     │    │
│  │    nip,                    -- SIAKAD field                  │    │
│  │    namalengkap,            -- SIAKAD field                  │    │
│  │    namapendidikan,         -- SIAKAD field                  │    │
│  │    jabatanfungsional       -- SIAKAD field                  │    │
│  │  FROM sdm.ms_pegawai                                        │    │
│  │  WHERE idstatusaktif = 'AA'                                 │    │
│  └────────────────────────────────────────────────────────────┘    │
│                           │                                         │
│                           ▼                                         │
│  Step 2: Apply Field Mapping (data_source.field_mapping)           │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │  SIAKAD Field      →    Form Field                         │    │
│  │  ─────────────────────────────────────                     │    │
│  │  nip               →    nip                                │    │
│  │  namalengkap       →    nama                               │    │
│  │  namapendidikan    →    pendidikan                         │    │
│  │  jabatanfungsional →    jabfung                            │    │
│  └────────────────────────────────────────────────────────────┘    │
│                           │                                         │
│                           ▼                                         │
│  Step 3: Apply Column Mapping (butir_column_mappings)              │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │  Form Field        →    Database Column                    │    │
│  │  ─────────────────────────────────────                     │    │
│  │  nip               →    c1                                 │    │
│  │  nama              →    c2                                 │    │
│  │  pendidikan        →    c3                                 │    │
│  │  jabfung           →    c4                                 │    │
│  └────────────────────────────────────────────────────────────┘    │
│                           │                                         │
│                           ▼                                         │
│  Step 4: Save to Local DB (Write to sim_pm)                        │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │  INSERT INTO butir_data (                                  │    │
│  │    pengisian_butir_id,                                     │    │
│  │    row_number,                                             │    │
│  │    c1,  -- nip value                                       │    │
│  │    c2,  -- nama value                                      │    │
│  │    c3,  -- pendidikan value                                │    │
│  │    c4   -- jabfung value                                   │    │
│  │  ) VALUES (...)                                            │    │
│  └────────────────────────────────────────────────────────────┘    │
│                                                                      │
└─────────────────────────────────────────────────────────────────────┘
```

## Service Layer

### 1. ButirDataProviderService

**Purpose**: Query data dari database eksternal (read-only)

**File**: `app/Services/ButirDataProviderService.php`

**Key Methods**:

```php
<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ButirDataProviderService
{
    /**
     * Get data from external source (READ-ONLY)
     *
     * @param string $type Data source type
     * @param array $filters Filters to apply
     * @return Collection
     */
    public function getData(string $type, array $filters = []): Collection
    {
        return match($type) {
            'dosen_aktif' => $this->getDosenAktif($filters),
            'dosen_per_prodi' => $this->getDosenPerProdi($filters),
            'mahasiswa_aktif' => $this->getMahasiswaAktif($filters),
            'mahasiswa_baru' => $this->getMahasiswaBaru($filters),
            'mahasiswa_lulus' => $this->getMahasiswaLulus($filters),
            'penelitian' => $this->getPenelitian($filters),
            'publikasi' => $this->getPublikasi($filters),
            'pengabdian' => $this->getPengabdian($filters),
            'kerjasama' => $this->getKerjasama($filters),
            default => collect()
        };
    }

    /**
     * Get dosen aktif from SIAKAD (READ-ONLY)
     */
    protected function getDosenAktif(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('sdm.ms_pegawai as p')
            ->leftJoin('sdm.lv_jenjangpendidikan as jp',
                'p.idpendidikan', '=', 'jp.idpendidikan')
            ->leftJoin('sdm.ms_fungsional as f',
                'p.idjfungsional', '=', 'f.idjfungsional')
            ->leftJoin('sdm.ms_unit as u',
                'p.idunit', '=', 'u.idunit')
            ->whereIn('p.idtipepeg', ['D', 'AD'])
            ->where('p.idstatusaktif', 'AA')
            ->select([
                'p.nip',
                'p.namalengkap as nama',
                'p.nidn',
                'jp.namapendidikan as pendidikan',
                'f.jabatanfungsional as jabatan_fungsional',
                'u.namaunit as unit_kerja',
                'p.bidangkeahlian as bidang_keahlian',
                'p.email'
            ]);

        // Apply filters
        if (!empty($filters['prodi_kode'])) {
            $query->where('u.kodeunit', $filters['prodi_kode']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    // ... other data source methods (all read-only)
}
```

### 2. ButirDataSyncService

**Purpose**: Sync data dari eksternal ke database lokal (write to local DB only)

**File**: `app/Services/ButirDataSyncService.php`

**Key Methods**:

```php
<?php

namespace App\Services;

use App\Models\ButirData;
use App\Models\PengisianButir;
use App\Models\DataSyncLog;
use Illuminate\Support\Facades\DB;

class ButirDataSyncService
{
    protected ButirDataProviderService $provider;

    public function __construct(ButirDataProviderService $provider)
    {
        $this->provider = $provider;
    }

    /**
     * Sync data from external source to local database
     *
     * @param int $pengisianButirId
     * @param int $userId
     * @return array Statistics
     */
    public function sync(int $pengisianButirId, int $userId): array
    {
        // Load pengisian with relationships
        $pengisian = PengisianButir::with('butirAkreditasi.columnMappings')
            ->findOrFail($pengisianButirId);

        $butir = $pengisian->butirAkreditasi;
        $dataSource = $butir->metadata['data_source'] ?? null;

        // Validate data source config
        if (!$dataSource || !($dataSource['enabled'] ?? false)) {
            throw new \Exception('Data source tidak diaktifkan untuk butir ini');
        }

        // Get mappings
        $columnMappings = $butir->columnMappings
            ->pluck('column_name', 'field_name')
            ->toArray();
        $fieldMapping = $dataSource['field_mapping'] ?? [];

        // Build filters
        $filters = $this->buildFilters($pengisian, $dataSource);

        // Fetch data from external DB (READ-ONLY)
        $externalData = $this->provider->getData(
            $dataSource['type'],
            $filters
        );

        // Transform and sync to local DB (WRITE to local only)
        $result = $this->transformAndSync(
            $pengisianButirId,
            $externalData,
            $columnMappings,
            $fieldMapping,
            $dataSource['sync_options'] ?? []
        );

        // Log sync to local DB
        $this->logSync($pengisianButirId, $dataSource['type'], $userId, $result);

        return $result;
    }

    /**
     * Transform and sync data to LOCAL database only
     */
    protected function transformAndSync(
        int $pengisianButirId,
        $externalData,
        array $columnMappings,
        array $fieldMapping,
        array $syncOptions
    ): array {
        $inserted = 0;
        $updated = 0;
        $unchanged = 0;

        $mode = $syncOptions['mode'] ?? 'merge';
        $identifier = $syncOptions['identifier'] ?? null;
        $identifierColumn = $identifier ?
            ($columnMappings[$identifier] ?? 'c1') : 'c1';

        // Use LOCAL database transaction
        DB::beginTransaction();
        try {
            // Replace mode: delete existing data from LOCAL DB
            if ($mode === 'replace') {
                ButirData::where('pengisian_butir_id', $pengisianButirId)
                    ->delete();  // Delete from LOCAL DB only
            }

            $rowNumber = ButirData::where('pengisian_butir_id', $pengisianButirId)
                ->max('row_number') ?? 0;

            foreach ($externalData as $row) {
                // Transform: SIAKAD → Form → Column
                $dataToSave = [];
                $identifierValue = null;

                foreach ($fieldMapping as $formField => $siakadField) {
                    $columnName = $columnMappings[$formField] ?? null;

                    if ($columnName && isset($row->$siakadField)) {
                        $dataToSave[$columnName] = $row->$siakadField;

                        if ($formField === $identifier) {
                            $identifierValue = $row->$siakadField;
                        }
                    }
                }

                if (empty($dataToSave)) continue;

                // Check if exists in LOCAL DB
                $existing = null;
                if ($mode === 'merge' && $identifierValue) {
                    $existing = ButirData::where('pengisian_butir_id', $pengisianButirId)
                        ->where($identifierColumn, $identifierValue)
                        ->first();
                }

                if ($existing) {
                    // Check if data changed
                    $hasChanges = false;
                    foreach ($dataToSave as $col => $val) {
                        if ($existing->$col !== $val) {
                            $hasChanges = true;
                            break;
                        }
                    }

                    if ($hasChanges) {
                        $existing->update($dataToSave);  // Update LOCAL DB
                        $updated++;
                    } else {
                        $unchanged++;
                    }
                } else {
                    $rowNumber++;
                    ButirData::create([  // Insert to LOCAL DB
                        'pengisian_butir_id' => $pengisianButirId,
                        'row_number' => $rowNumber,
                        ...$dataToSave
                    ]);
                    $inserted++;
                }
            }

            DB::commit();  // Commit LOCAL DB transaction
        } catch (\Exception $e) {
            DB::rollBack();  // Rollback LOCAL DB only
            throw $e;
        }

        return [
            'inserted' => $inserted,
            'updated' => $updated,
            'unchanged' => $unchanged,
            'total_fetched' => count($externalData)
        ];
    }

    /**
     * Build filters from periode context
     */
    protected function buildFilters(
        PengisianButir $pengisian,
        array $dataSource
    ): array {
        $configFilters = $dataSource['filters'] ?? [];
        $result = [];

        // Auto-inject prodi filter
        if ($configFilters['by_prodi'] ?? false) {
            $periode = $pengisian->periodeAkreditasi;
            if ($periode->program_studi_id) {
                $prodi = $periode->programStudi;
                $result['prodi_kode'] = $prodi->kode_siakad ?? $prodi->kode;
            }
        }

        return $result;
    }

    /**
     * Log sync to LOCAL database
     */
    protected function logSync(
        int $pengisianButirId,
        string $type,
        int $userId,
        array $result
    ): void {
        // Write to LOCAL DB only
        DataSyncLog::create([
            'pengisian_butir_id' => $pengisianButirId,
            'data_source_type' => $type,
            'sync_at' => now(),
            'synced_by' => $userId,
            'records_fetched' => $result['total_fetched'],
            'records_inserted' => $result['inserted'],
            'records_updated' => $result['updated'],
            'records_unchanged' => $result['unchanged'],
            'status' => 'success',
        ]);
    }
}
```

### 3. PeriodeAkreditasiService

**Purpose**: Handle periode-butir operations

**File**: `app/Services/PeriodeAkreditasiService.php`

**Key Methods**:

```php
<?php

namespace App\Services;

use App\Models\PeriodeAkreditasi;
use App\Models\ButirAkreditasi;
use Illuminate\Support\Facades\DB;

class PeriodeAkreditasiService
{
    /**
     * Import butir from template to periode
     *
     * @param int $periodeId
     * @param array $butirIds Array of butir IDs to import
     * @return array Statistics
     */
    public function importButir(int $periodeId, array $butirIds): array
    {
        $periode = PeriodeAkreditasi::findOrFail($periodeId);

        // Get existing butir IDs to prevent duplicates
        $existingButirIds = $periode->butirs()->pluck('butir_akreditasi_id')->toArray();

        // Filter out already imported butir
        $newButirIds = array_diff($butirIds, $existingButirIds);

        if (empty($newButirIds)) {
            return [
                'imported' => 0,
                'skipped' => count($butirIds),
                'message' => 'Semua butir sudah ada di periode ini'
            ];
        }

        // Get butir with their default urutan
        $butirs = ButirAkreditasi::whereIn('id', $newButirIds)
            ->orderBy('urutan')
            ->get();

        // Get max urutan in periode
        $maxUrutan = $periode->butirs()->max('urutan') ?? 0;

        // Prepare pivot data
        $pivotData = [];
        foreach ($butirs as $index => $butir) {
            $pivotData[$butir->id] = [
                'urutan' => $maxUrutan + $index + 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Attach to periode (write to LOCAL DB)
        $periode->butirs()->attach($pivotData);

        return [
            'imported' => count($newButirIds),
            'skipped' => count($butirIds) - count($newButirIds),
            'message' => count($newButirIds) . ' butir berhasil di-import'
        ];
    }

    /**
     * Reorder butir in periode
     *
     * @param int $periodeId
     * @param array $newOrder Array of ['butir_id' => X, 'urutan' => Y]
     * @return bool
     */
    public function reorderButir(int $periodeId, array $newOrder): bool
    {
        $periode = PeriodeAkreditasi::findOrFail($periodeId);

        DB::beginTransaction();
        try {
            foreach ($newOrder as $item) {
                $periode->butirs()->updateExistingPivot($item['butir_id'], [
                    'urutan' => $item['urutan'],
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Toggle butir active status
     *
     * @param int $periodeId
     * @param int $butirId
     * @return bool New status
     */
    public function toggleButirActive(int $periodeId, int $butirId): bool
    {
        $periode = PeriodeAkreditasi::findOrFail($periodeId);

        $pivot = $periode->butirs()
            ->wherePivot('butir_akreditasi_id', $butirId)
            ->first();

        if (!$pivot) {
            throw new \Exception('Butir tidak ditemukan di periode ini');
        }

        $newStatus = !$pivot->pivot->is_active;

        $periode->butirs()->updateExistingPivot($butirId, [
            'is_active' => $newStatus,
            'updated_at' => now(),
        ]);

        return $newStatus;
    }

    /**
     * Remove butir from periode
     *
     * @param int $periodeId
     * @param int $butirId
     * @return bool
     */
    public function removeButir(int $periodeId, int $butirId): bool
    {
        $periode = PeriodeAkreditasi::findOrFail($periodeId);

        // Detach from pivot table (delete from LOCAL DB)
        $periode->butirs()->detach($butirId);

        return true;
    }
}
```

## API Endpoints

### 1. Periode-Butir Management

```php
// routes/api.php

// Get butir in periode
GET /api/periode-akreditasi/{id}/butirs
Response: {
    "success": true,
    "data": [
        {
            "id": 1,
            "kode": "C.1.1",
            "nama": "Visi Keilmuan",
            "pivot": {
                "urutan": 1,
                "is_active": true
            }
        }
    ]
}

// Import butir to periode
POST /api/periode-akreditasi/{id}/butirs
Request: {
    "butir_ids": [1, 2, 3, 4]
}
Response: {
    "success": true,
    "data": {
        "imported": 4,
        "skipped": 0,
        "message": "4 butir berhasil di-import"
    }
}

// Reorder butir
PUT /api/periode-akreditasi/{id}/butirs/reorder
Request: {
    "order": [
        {"butir_id": 3, "urutan": 1},
        {"butir_id": 1, "urutan": 2},
        {"butir_id": 2, "urutan": 3}
    ]
}
Response: {
    "success": true,
    "message": "Urutan butir berhasil diupdate"
}

// Toggle butir active
PATCH /api/periode-akreditasi/{id}/butirs/{butirId}/toggle
Response: {
    "success": true,
    "data": {
        "is_active": false
    }
}

// Remove butir from periode
DELETE /api/periode-akreditasi/{id}/butirs/{butirId}
Response: {
    "success": true,
    "message": "Butir berhasil dihapus dari periode"
}
```
"" 
