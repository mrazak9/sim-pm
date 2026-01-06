# Design Document (Part 2) - API & Frontend

## API Endpoints (Continued)

### 2. Data Sync Endpoints

```php
// Sync data from SIAKAD
POST /api/pengisian-butir/{id}/sync-data
Response: {
    "success": true,
    "message": "Data berhasil di-sync dari SIAKAD",
    "data": {
        "total_fetched": 25,
        "inserted": 20,
        "updated": 3,
        "unchanged": 2,
        "sync_at": "2025-12-16T10:30:00Z"
    }
}

// Get sync history
GET /api/pengisian-butir/{id}/sync-logs
Response: {
    "success": true,
    "data": [
        {
            "id": 1,
            "data_source_type": "dosen_per_prodi",
            "sync_at": "2025-12-16T10:30:00Z",
            "synced_by": {
                "id": 5,
                "name": "John Doe"
            },
            "records_fetched": 25,
            "records_inserted": 20,
            "records_updated": 3,
            "status": "success"
        }
    ]
}

// Preview data before sync
GET /api/pengisian-butir/{id}/preview-sync
Response: {
    "success": true,
    "data": {
        "preview": [
            {
                "nip": "198501012010121001",
                "nama": "Dr. John Doe, S.Kom., M.T.",
                "pendidikan": "S3"
            }
        ],
        "total": 25,
        "filters_applied": {
            "prodi_kode": "TI"
        }
    }
}
```

### 3. Data Source Configuration Endpoints

```php
// Get available data source types
GET /api/data-sources
Response: {
    "success": true,
    "data": [
        {
            "type": "dosen_aktif",
            "name": "Dosen Aktif",
            "description": "Data dosen aktif dari SIAKAD"
        },
        {
            "type": "dosen_per_prodi",
            "name": "Dosen per Prodi",
            "description": "Data dosen per program studi"
        }
    ]
}

// Get available fields for data source type
GET /api/data-sources/{type}/fields
Response: {
    "success": true,
    "data": [
        {
            "name": "nip",
            "label": "NIP",
            "type": "string"
        },
        {
            "name": "namalengkap",
            "label": "Nama Lengkap",
            "type": "string"
        }
    ]
}
```

## Frontend Components

### 1. ImportButirModal.vue

**Purpose**: Modal untuk import butir dari template ke periode

**Key Features**:

- Tampilkan tree/list butir dari instrumen
- Checkbox untuk pilih butir (multi-select)
- Filter by kategori
- Search butir by kode/nama
- Preview jumlah butir yang akan di-import

**Props**:

```typescript
interface Props {
  periodeId: number;
  instrumenId: number;
  show: boolean;
}
```

**Events**:

```typescript
interface Events {
  "update:show": (value: boolean) => void;
  imported: (result: ImportResult) => void;
}
```

**Template Structure**:

```vue
<template>
  <Modal :show="show" @close="$emit('update:show', false)">
    <div class="p-6">
      <h3 class="text-lg font-semibold mb-4">Import Butir Akreditasi</h3>

      <!-- Search & Filter -->
      <div class="mb-4 flex gap-2">
        <input
          v-model="search"
          placeholder="Cari butir..."
          class="flex-1 px-3 py-2 border rounded"
        />
        <select v-model="filterKategori" class="px-3 py-2 border rounded">
          <option value="">Semua Kategori</option>
          <option value="Kondisi">Kondisi</option>
          <option value="Kinerja">Kinerja</option>
        </select>
      </div>

      <!-- Butir List with Checkbox -->
      <div class="max-h-96 overflow-y-auto border rounded p-4">
        <div
          v-for="butir in filteredButirs"
          :key="butir.id"
          class="flex items-center gap-2 py-2 hover:bg-gray-50"
        >
          <input type="checkbox" :value="butir.id" v-model="selectedButirIds" />
          <span class="font-mono text-sm">{{ butir.kode }}</span>
          <span class="flex-1">{{ butir.nama }}</span>
          <span class="text-xs text-gray-500">{{ butir.kategori }}</span>
        </div>
      </div>

      <!-- Summary -->
      <div class="mt-4 p-3 bg-blue-50 rounded">
        <p class="text-sm text-blue-800">
          {{ selectedButirIds.length }} butir dipilih
        </p>
      </div>

      <!-- Actions -->
      <div class="mt-6 flex justify-end gap-2">
        <button
          @click="$emit('update:show', false)"
          class="px-4 py-2 border rounded hover:bg-gray-50"
        >
          Batal
        </button>
        <button
          @click="importButir"
          :disabled="selectedButirIds.length === 0 || importing"
          class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50"
        >
          {{ importing ? "Importing..." : "Import" }}
        </button>
      </div>
    </div>
  </Modal>
</template>
```

### 2. SyncDataButton.vue

**Purpose**: Komponen tombol sync data dengan status dan history

**Key Features**:

- Tombol sync dengan loading state
- Tampilkan last sync info
- Tampilkan hasil sync (inserted/updated/unchanged)
- Link ke sync history modal

**Props**:

```typescript
interface Props {
  pengisianButirId: number;
  dataSource: DataSourceConfig;
  lastSync?: DataSyncLog;
}
```

**Template Structure**:

```vue
<template>
  <div v-if="dataSource?.enabled" class="mb-4 p-4 bg-blue-50 rounded-lg">
    <div class="flex items-center justify-between">
      <div>
        <h4 class="font-medium text-blue-800">
          {{ dataSource.description }}
        </h4>
        <p class="text-sm text-blue-600">Terakhir sync: {{ lastSyncText }}</p>
      </div>
      <div class="flex gap-2">
        <button
          @click="showHistory = true"
          class="px-3 py-2 text-sm border border-blue-600 text-blue-600 rounded hover:bg-blue-50"
        >
          📊 History
        </button>
        <button
          @click="syncData"
          :disabled="syncing"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
        >
          <span v-if="syncing">⏳ Syncing...</span>
          <span v-else>🔄 Sync Data dari SIAKAD</span>
        </button>
      </div>
    </div>

    <!-- Sync Result -->
    <div
      v-if="syncResult"
      class="mt-3 p-3 bg-white rounded border border-blue-200"
    >
      <p class="text-sm font-medium text-gray-700 mb-2">Hasil Sync:</p>
      <div class="flex gap-4 text-sm">
        <span class="text-green-600">✓ {{ syncResult.inserted }} baru</span>
        <span class="text-blue-600">↻ {{ syncResult.updated }} diupdate</span>
        <span class="text-gray-600"
          >= {{ syncResult.unchanged }} tidak berubah</span
        >
      </div>
    </div>

    <!-- Sync History Modal -->
    <SyncHistoryModal
      v-model:show="showHistory"
      :pengisian-butir-id="pengisianButirId"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import axios from "axios";

const props = defineProps<{
  pengisianButirId: number;
  dataSource: DataSourceConfig;
  lastSync?: DataSyncLog;
}>();

const emit = defineEmits<{
  synced: [result: SyncResult];
}>();

const syncing = ref(false);
const syncResult = ref<SyncResult | null>(null);
const showHistory = ref(false);

const lastSyncText = computed(() => {
  if (!props.lastSync) return "Belum pernah";
  return new Date(props.lastSync.sync_at).toLocaleString("id-ID");
});

const syncData = async () => {
  syncing.value = true;
  syncResult.value = null;

  try {
    const response = await axios.post(
      `/api/pengisian-butir/${props.pengisianButirId}/sync-data`
    );

    syncResult.value = response.data.data;
    emit("synced", response.data.data);

    // Auto-hide result after 5 seconds
    setTimeout(() => {
      syncResult.value = null;
    }, 5000);
  } catch (error: any) {
    alert("Gagal sync: " + (error.response?.data?.message || error.message));
  } finally {
    syncing.value = false;
  }
};
</script>
```

### 3. DataSourceConfigTab.vue

**Purpose**: Tab konfigurasi data source di Template Builder

**Key Features**:

- Enable/disable data source
- Pilih tipe data source
- Field mapping table (Form Field ↔ SIAKAD Field)
- Sync options configuration

**Template Structure**:

```vue
<template>
  <div class="p-6">
    <h3 class="text-lg font-semibold mb-4">Konfigurasi Data Source</h3>

    <!-- Enable Toggle -->
    <div class="mb-6">
      <label class="flex items-center gap-2">
        <input type="checkbox" v-model="config.enabled" class="w-4 h-4" />
        <span class="font-medium">Aktifkan Tarik Data dari SIAKAD</span>
      </label>
    </div>

    <div v-if="config.enabled" class="space-y-6">
      <!-- Data Source Type -->
      <div>
        <label class="block text-sm font-medium mb-2">Tipe Data Source</label>
        <select
          v-model="config.type"
          @change="loadAvailableFields"
          class="w-full px-3 py-2 border rounded"
        >
          <option value="">Pilih tipe...</option>
          <option
            v-for="type in dataSourceTypes"
            :key="type.type"
            :value="type.type"
          >
            {{ type.name }}
          </option>
        </select>
      </div>

      <!-- Description -->
      <div>
        <label class="block text-sm font-medium mb-2">Deskripsi</label>
        <input
          v-model="config.description"
          placeholder="Contoh: Data Dosen Tetap dari SIAKAD"
          class="w-full px-3 py-2 border rounded"
        />
      </div>

      <!-- Field Mapping -->
      <div v-if="config.type">
        <h4 class="font-medium mb-3">Field Mapping</h4>
        <div class="border rounded overflow-hidden">
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-2 text-left text-sm font-medium">
                  Field Form
                </th>
                <th class="px-4 py-2 text-left text-sm font-medium">
                  Field SIAKAD
                </th>
                <th class="px-4 py-2 text-left text-sm font-medium">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="formField in formFields"
                :key="formField.name"
                class="border-t"
              >
                <td class="px-4 py-2 font-mono text-sm">
                  {{ formField.name }}
                </td>
                <td class="px-4 py-2">
                  <select
                    v-model="config.field_mapping[formField.name]"
                    class="w-full px-2 py-1 border rounded text-sm"
                  >
                    <option value="">-- Tidak di-map --</option>
                    <option
                      v-for="field in availableFields"
                      :key="field.name"
                      :value="field.name"
                    >
                      {{ field.label }} ({{ field.name }})
                    </option>
                  </select>
                </td>
                <td class="px-4 py-2">
                  <span
                    v-if="config.field_mapping[formField.name]"
                    class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded"
                  >
                    ✅ Mapped
                  </span>
                  <span
                    v-else
                    class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded"
                  >
                    ⚪ Manual
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Sync Options -->
      <div>
        <h4 class="font-medium mb-3">Sync Options</h4>
        <div class="space-y-3">
          <div>
            <label class="block text-sm font-medium mb-2">Mode Sync</label>
            <div class="space-y-2">
              <label class="flex items-center gap-2">
                <input
                  type="radio"
                  v-model="config.sync_options.mode"
                  value="merge"
                />
                <span class="text-sm">Merge - Update existing, add new</span>
              </label>
              <label class="flex items-center gap-2">
                <input
                  type="radio"
                  v-model="config.sync_options.mode"
                  value="replace"
                />
                <span class="text-sm">Replace - Hapus semua, isi ulang</span>
              </label>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium mb-2">
              Identifier (untuk deteksi data yang sama)
            </label>
            <select
              v-model="config.sync_options.identifier"
              class="w-full px-3 py-2 border rounded"
            >
              <option value="">Pilih field...</option>
              <option
                v-for="field in formFields"
                :key="field.name"
                :value="field.name"
              >
                {{ field.name }}
              </option>
            </select>
          </div>

          <div class="space-y-2">
            <label class="flex items-center gap-2">
              <input
                type="checkbox"
                v-model="config.sync_options.allow_manual_add"
              />
              <span class="text-sm">Izinkan tambah data manual</span>
            </label>
            <label class="flex items-center gap-2">
              <input type="checkbox" v-model="config.sync_options.allow_edit" />
              <span class="text-sm">Izinkan edit data hasil sync</span>
            </label>
          </div>
        </div>
      </div>
    </div>

    <!-- Save Button -->
    <div class="mt-6 flex justify-end">
      <button
        @click="saveConfig"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        Simpan Konfigurasi
      </button>
    </div>
  </div>
</template>
```

## Error Handling

### 1. Database Connection Errors

```php
try {
    $data = $this->provider->getData($type, $filters);
} catch (\PDOException $e) {
    return response()->json([
        'success' => false,
        'message' => 'Gagal terhubung ke database SIAKAD',
        'error' => 'CONNECTION_FAILED'
    ], 500);
}
```

### 2. Data Source Not Configured

```php
if (!$dataSource || !($dataSource['enabled'] ?? false)) {
    return response()->json([
        'success' => false,
        'message' => 'Data source tidak diaktifkan untuk butir ini',
        'error' => 'DATA_SOURCE_DISABLED'
    ], 400);
}
```

### 3. Invalid Field Mapping

```php
if (empty($fieldMapping)) {
    return response()->json([
        'success' => false,
        'message' => 'Konfigurasi field mapping tidak valid',
        'error' => 'INVALID_FIELD_MAPPING'
    ], 400);
}
```

### 4. Sync Transaction Rollback

```php
DB::beginTransaction();
try {
    // Sync operations...
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();

    // Log error to LOCAL DB
    DataSyncLog::create([
        'pengisian_butir_id' => $pengisianButirId,
        'data_source_type' => $type,
        'sync_at' => now(),
        'synced_by' => $userId,
        'status' => 'failed',
        'error_message' => $e->getMessage(),
    ]);

    throw $e;
}
```

## Testing Strategy

### 1. Unit Tests

**Test Coverage**:

- Model relationships (pivot table)
- Service methods (import, reorder, toggle, sync)
- Field mapping transformation logic
- Filter building logic

**Example Test**:

```php
<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\PeriodeAkreditasiService;
use App\Models\PeriodeAkreditasi;
use App\Models\ButirAkreditasi;

class PeriodeAkreditasiServiceTest extends TestCase
{
    public function test_import_butir_creates_pivot_records()
    {
        $periode = PeriodeAkreditasi::factory()->create();
        $butirs = ButirAkreditasi::factory()->count(3)->create();

        $service = new PeriodeAkreditasiService();
        $result = $service->importButir(
            $periode->id,
            $butirs->pluck('id')->toArray()
        );

        $this->assertEquals(3, $result['imported']);
        $this->assertEquals(3, $periode->butirs()->count());
    }

    public function test_import_butir_prevents_duplicates()
    {
        $periode = PeriodeAkreditasi::factory()->create();
        $butir = ButirAkreditasi::factory()->create();

        // First import
        $periode->butirs()->attach($butir->id, [
            'urutan' => 1,
            'is_active' => true
        ]);

        // Try to import again
        $service = new PeriodeAkreditasiService();
        $result = $service->importButir($periode->id, [$butir->id]);

        $this->assertEquals(0, $result['imported']);
        $this->assertEquals(1, $result['skipped']);
    }
}
```

### 2. Integration Tests

**Test Coverage**:

- API endpoints (import, reorder, toggle, sync)
- Database transactions
- External database read operations
- Error handling and rollback

**Example Test**:

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\PeriodeAkreditasi;
use App\Models\ButirAkreditasi;

class PeriodeButirApiTest extends TestCase
{
    public function test_can_import_butir_to_periode()
    {
        $user = User::factory()->create();
        $periode = PeriodeAkreditasi::factory()->create();
        $butirs = ButirAkreditasi::factory()->count(3)->create();

        $response = $this->actingAs($user)
            ->postJson("/api/periode-akreditasi/{$periode->id}/butirs", [
                'butir_ids' => $butirs->pluck('id')->toArray()
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'imported' => 3,
                    'skipped' => 0
                ]
            ]);
    }

    public function test_can_toggle_butir_active_status()
    {
        $user = User::factory()->create();
        $periode = PeriodeAkreditasi::factory()->create();
        $butir = ButirAkreditasi::factory()->create();

        $periode->butirs()->attach($butir->id, [
            'urutan' => 1,
            'is_active' => true
        ]);

        $response = $this->actingAs($user)
            ->patchJson("/api/periode-akreditasi/{$periode->id}/butirs/{$butir->id}/toggle");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'is_active' => false
                ]
            ]);
    }
}
```

### 3. Database Tests

**Test Coverage**:

- Pivot table constraints (unique, foreign keys)
- Cascade delete behavior
- Index performance

**Example Test**:

```php
public function test_pivot_table_enforces_unique_constraint()
{
    $periode = PeriodeAkreditasi::factory()->create();
    $butir = ButirAkreditasi::factory()->create();

    // First attach
    $periode->butirs()->attach($butir->id, [
        'urutan' => 1,
        'is_active' => true
    ]);

    // Try to attach again - should throw exception
    $this->expectException(\Illuminate\Database\QueryException::class);

    $periode->butirs()->attach($butir->id, [
        'urutan' => 2,
        'is_active' => true
    ]);
}

public function test_cascade_delete_removes_pivot_records()
{
    $periode = PeriodeAkreditasi::factory()->create();
    $butir = ButirAkreditasi::factory()->create();

    $periode->butirs()->attach($butir->id);

    $this->assertDatabaseHas('periode_butirs', [
        'periode_akreditasi_id' => $periode->id,
        'butir_akreditasi_id' => $butir->id
    ]);

    // Delete periode
    $periode->delete();

    // Pivot record should be deleted
    $this->assertDatabaseMissing('periode_butirs', [
        'periode_akreditasi_id' => $periode->id,
        'butir_akreditasi_id' => $butir->id
    ]);
}
```

## Performance Optimization

### 1. Database Query Optimization

**Eager Loading**:

```php
// Bad - N+1 query
$periode = PeriodeAkreditasi::find($id);
foreach ($periode->butirs as $butir) {
    echo $butir->instrumen->nama;  // N queries
}

// Good - Eager loading
$periode = PeriodeAkreditasi::with('butirs.instrumen')->find($id);
foreach ($periode->butirs as $butir) {
    echo $butir->instrumen->nama;  // 1 query
}
```

**Batch Operations**:

```php
// Bad - Multiple queries
foreach ($butirIds as $butirId) {
    $periode->butirs()->attach($butirId, ['urutan' => $i++]);
}

// Good - Single batch insert
$pivotData = [];
foreach ($butirIds as $i => $butirId) {
    $pivotData[$butirId] = ['urutan' => $i + 1, 'is_active' => true];
}
$periode->butirs()->attach($pivotData);
```

### 2. Caching Strategy

**Cache Data Source Types**:

```php
public function getAvailableTypes(): array
{
    return Cache::remember('data_source_types', 3600, function () {
        return [
            'dosen_aktif' => 'Dosen Aktif',
            'dosen_per_prodi' => 'Dosen per Program Studi',
            // ...
        ];
    });
}
```

**Cache Available Fields**:

```php
public function getAvailableFields(string $type): array
{
    return Cache::remember("data_source_fields_{$type}", 3600, function () use ($type) {
        // Return fields for this type
    });
}
```

### 3. Sync Performance

**Chunk Processing for Large Datasets**:

```php
// Process in chunks of 100
$externalData->chunk(100)->each(function ($chunk) use ($pengisianButirId) {
    foreach ($chunk as $row) {
        // Process row
    }
});
```

**Batch Insert**:

```php
// Collect all inserts
$inserts = [];
foreach ($externalData as $row) {
    $inserts[] = [
        'pengisian_butir_id' => $pengisianButirId,
        'row_number' => ++$rowNumber,
        ...$dataToSave
    ];
}

// Single batch insert
ButirData::insert($inserts);
```

## Security Considerations

### 1. Database Access Control

**Read-Only User for External DB**:

```php
// config/database.php
'siakad' => [
    'driver' => 'pgsql',
    'host' => env('SIAKAD_DB_HOST'),
    'database' => env('SIAKAD_DB_DATABASE'),
    'username' => env('SIAKAD_DB_USERNAME'),  // Read-only user
    'password' => env('SIAKAD_DB_PASSWORD'),
    'charset' => 'utf8',
    'prefix' => '',
    'schema' => 'public',
    'sslmode' => 'prefer',
    'options' => [
        PDO::ATTR_EMULATE_PREPARES => true,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ],
],
```

### 2. Permission Checks

**Middleware**:

```php
// Check if user is PIC of this butir
if ($pengisian->pic_user_id !== auth()->id()) {
    abort(403, 'Anda bukan PIC butir ini');
}

// Check if periode is not expired
if ($periode->is_expired) {
    abort(403, 'Periode sudah berakhir');
}

// Check if pengisian is not approved
if ($pengisian->status === 'approved') {
    abort(403, 'Pengisian sudah approved, tidak bisa di-sync ulang');
}
```

### 3. Input Validation

**Request Validation**:

```php
public function importButir(Request $request, $id)
{
    $validated = $request->validate([
        'butir_ids' => 'required|array|min:1',
        'butir_ids.*' => 'required|integer|exists:butir_akreditasis,id'
    ]);

    // Process...
}
```

## Deployment Checklist

- [ ] Run database migrations (periode_butirs, data_sync_logs)
- [ ] Update butir_akreditasis table (add instrumen_id, remove old columns)
- [ ] Configure read-only database connections for external DBs
- [ ] Test all data source types connectivity
- [ ] Deploy backend services
- [ ] Deploy frontend components
- [ ] Run integration tests
- [ ] Monitor sync performance
- [ ] Set up error logging and alerting

## Monitoring & Logging

### 1. Sync Metrics

**Track**:

- Sync success rate
- Average sync duration
- Records processed per sync
- Error frequency by type

### 2. Database Performance

**Monitor**:

- Query execution time
- Connection pool usage
- Slow query log
- Index usage

### 3. Error Tracking

**Log**:

- Failed sync attempts
- Connection errors
- Data validation errors
- Transaction rollbacks

## Conclusion

Design ini memastikan:

- ✅ Database eksternal hanya dibaca (read-only)
- ✅ Database lokal yang dimodifikasi (write operations)
- ✅ Pivot table untuk relasi many-to-many tanpa duplikasi
- ✅ Field mapping transformation yang fleksibel
- ✅ Atomic transactions untuk data consistency
- ✅ Error handling yang robust
- ✅ Performance optimization
- ✅ Security best practices

Implementasi mengikuti Laravel best practices dan Vue.js composition API untuk maintainability dan scalability.
