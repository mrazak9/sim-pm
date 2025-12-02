# 🔄 STRATEGI INTEGRASI DATABASE LEGACY - SIM-PM

> **Dokumen:** Panduan Integrasi Database Legacy ke SIM-PM Baru  
> **Tujuan:** Membaca data langsung dari database legacy tanpa migrasi data  
> **Metode:** Direct Read dengan Dual Database Connection  
> **Dibuat:** 2025-12-01  
> **Status:** ✅ Implemented (Unit Kerja)  
> **Update:** 2025-12-01

---

## 📋 DAFTAR ISI

1. [Overview Strategi](#overview-strategi)
2. [Persiapan](#persiapan)
3. [Step-by-Step Implementation](#step-by-step-implementation)
4. [Checklist per Tabel](#checklist-per-tabel)
5. [Testing & Validation](#testing--validation)
6. [Troubleshooting](#troubleshooting)
7. [Status Implementasi](#status-implementasi)

---

## 🎯 OVERVIEW STRATEGI

### Konsep: Direct Read dari Database Legacy

**PENTING:** Kita TIDAK melakukan migrasi data. Aplikasi baru membaca langsung dari database lama.

```
┌─────────────────────────────────────────────────────────────┐
│              APLIKASI LAMA (Masih Berjalan)                 │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Database Legacy: simmutunewver                      │   │
│  │  Schema: gate, public, dll                           │   │
│  │  - Struktur tabel lama                               │   │
│  │  - Field names berbeda                               │   │
│  │  - Primary keys berbeda                              │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                            ↑
                    READ ONLY (Direct)
                            ↑
┌─────────────────────────────────────────────────────────────┐
│                 APLIKASI BARU (SIM-PM)                      │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Dual Database Connection                            │   │
│  │  - Connection 'pgsql' → Database baru (sim_pm)       │   │
│  │  - Connection 'legacy' → Database lama (simmutunewver)│  │
│  │                                                       │   │
│  │  Model menggunakan connection 'legacy'               │   │
│  │  Accessor untuk mapping field                        │   │
│  │  Resource untuk format API response                  │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

### Keuntungan Pendekatan Ini:

✅ **Tidak Perlu Migrasi Data** - Data tetap di database asli  
✅ **Zero Downtime** - Implementasi cepat tanpa gangguan  
✅ **Aman** - Tidak ada risiko data loss  
✅ **Reversible** - Mudah rollback jika ada masalah  
✅ **Aplikasi Lama Tetap Jalan** - Tidak mengganggu operasional

### Kekurangan:

⚠️ **Read-Only** - Tidak bisa CRUD (Create/Update/Delete)  
⚠️ **Tergantung Struktur Legacy** - Harus ikuti struktur tabel lama  
⚠️ **Perlu Accessor** - Mapping field manual di Model  
⚠️ **Tidak Ada Validasi** - Tidak bisa enforce business rules baru

---

## 🔧 PERSIAPAN MIGRASI

### 1. Analisis Database Legacy

**Checklist Analisis:**

- [ ] Dokumentasi struktur tabel lama (ERD)
- [ ] List semua tabel yang akan dimigrasi
- [ ] Identifikasi field mapping (nama field lama → baru)
- [ ] Identifikasi relationships (foreign keys)
- [ ] Hitung volume data per tabel
- [ ] Identifikasi data yang corrupt/invalid
- [ ] List stored procedures/triggers yang dipakai
- [ ] Dokumentasi business rules dari aplikasi lama

**Template Analisis Tabel:**

```markdown
## Tabel: users_old

### Struktur Lama:

- id_user (INT, PK)
- nama_lengkap (VARCHAR)
- email_user (VARCHAR)
- password_hash (VARCHAR)
- nip_pegawai (VARCHAR)
- id_unit_kerja (INT, FK)
- status_aktif (TINYINT)
- created_date (DATETIME)

### Mapping ke Struktur Baru:

- id_user → id
- nama_lengkap → name
- email_user → email
- password_hash → password
- nip_pegawai → nip
- id_unit_kerja → unit_kerja_id
- status_aktif → is_active (boolean)
- created_date → created_at

### Volume Data: 1,250 records

### Dependencies: unit_kerjas, jabatans

### Issues: 15 records dengan email NULL
```

### 2. Setup Environment

**File: `.env` - Tambahkan konfigurasi database legacy:**

```env
# Database Baru (SIM-PM)
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sim_pm_new
DB_USERNAME=postgres
DB_PASSWORD=secret


```

### 3. Backup Strategy

**Sebelum Migrasi:**

```bash
# Backup database lama
mysqldump -u root -p sim_pm_old > backup_legacy_$(date +%Y%m%d).sql

# Backup database baru (jika sudah ada data)
pg_dump -U postgres sim_pm_new > backup_new_$(date +%Y%m%d).sql
```

**Simpan di:**

- `/storage/backups/` (local)
- Cloud storage (S3/Google Drive)
- External hard drive

---

## 📅 PHASE-BY-PHASE MIGRATION PLAN

### **PHASE 0: SETUP & PREPARATION** (1-2 Hari)

**Tujuan:** Setup infrastruktur untuk dual database connection

**Tasks:**

- [ ] Setup koneksi database legacy di `config/database.php`
- [ ] Test koneksi ke kedua database
- [ ] Buat folder struktur untuk migrasi: `app/Legacy/`
- [ ] Install dependencies jika perlu
- [ ] Setup logging untuk tracking migrasi
- [ ] Buat migration tracking table

**Deliverables:**

- Dual database connection berfungsi
- Legacy models dapat query data lama
- Migration log system ready

**Testing:**

```bash
# Test koneksi legacy
php artisan tinker
>>> DB::connection('legacy')->table('users_old')->count()

# Test koneksi baru
>>> DB::connection('pgsql')->table('users')->count()
```

---

### **PHASE 1: MASTER DATA - USERS & ROLES** (3-5 Hari)

**Tujuan:** Migrasi data users, roles, dan permissions

**Priority:** CRITICAL (Dibutuhkan untuk login)

**Tables to Migrate:**

1. `users_old` → `users`
2. `roles_old` → `roles`
3. `permissions_old` → `permissions`
4. `user_roles_old` → `model_has_roles`

**Migration Steps:**

1. **Analisis Data**

   ```bash
   php artisan migrate:analyze users --connection=legacy
   ```

   Output: Jumlah records, data issues, missing values

2. **Dry Run (Test tanpa save)**

   ```bash
   php artisan migrate:legacy users --dry-run
   ```

   Output: Preview data yang akan dimigrasi

3. **Migrasi Real**

   ```bash
   php artisan migrate:legacy users --batch=100
   ```

   Output: Progress bar, success/failed count

4. **Validasi**
   ```bash
   php artisan migrate:validate users
   ```
   Output: Comparison report (old vs new)

**Data Transformation:**

- Password: Re-hash jika format berbeda
- Email: Lowercase & trim
- Status: Convert TINYINT → boolean
- Timestamps: Convert format jika berbeda

**Rollback Plan:**

```bash
php artisan migrate:rollback users
```

**Success Criteria:**

- ✅ 100% users termigrasi
- ✅ Login berfungsi dengan credentials lama
- ✅ Roles & permissions sesuai
- ✅ No data loss

---

### **PHASE 2: MASTER DATA - ORGANIZATIONAL** (3-5 Hari)

**Tujuan:** Migrasi data organisasi (Unit Kerja, Prodi, Jabatan)

**Priority:** HIGH (Dibutuhkan banyak modul)

**Tables to Migrate:**

1. `unit_kerja_old` → `unit_kerjas`
2. `program_studi_old` → `program_studis`
3. `jabatan_old` → `jabatans`
4. `tahun_akademik_old` → `tahun_akademiks`

**Migration Order:**

```
1. Unit Kerja (parent dulu, children kemudian)
2. Program Studi (depends on Unit Kerja)
3. Jabatan (independent)
4. Tahun Akademik (independent)
```

**Special Handling:**

- **Hierarchical Data:** Unit Kerja dengan parent-child

  ```php
  // Migrasi parent dulu
  $roots = LegacyUnitKerja::whereNull('parent_id')->get();
  // Lalu children
  $children = LegacyUnitKerja::whereNotNull('parent_id')->get();
  ```

- **Foreign Keys:** Update references setelah migrasi
  ```php
  // Simpan mapping ID lama → ID baru
  $idMapping = [
    'old_id_1' => 'new_id_1',
    'old_id_2' => 'new_id_2',
  ];
  ```

**Commands:**

```bash
# Migrasi per modul
php artisan migrate:legacy unit-kerja
php artisan migrate:legacy prodi
php artisan migrate:legacy jabatan
php artisan migrate:legacy tahun-akademik

# Atau sekaligus
php artisan migrate:legacy master-data --all
```

**Success Criteria:**

- ✅ Semua master data termigrasi
- ✅ Hierarchical structure intact
- ✅ Foreign key relationships valid
- ✅ Dropdown di aplikasi berfungsi

---

### **PHASE 3: TRANSACTIONAL DATA - IKU** (5-7 Hari)

**Tujuan:** Migrasi data IKU historis

**Priority:** MEDIUM (Data historis untuk reporting)

**Tables to Migrate:**

1. `iku_old` → `ikus`
2. `iku_target_old` → `iku_targets`
3. `iku_progress_old` → `iku_progress`

**Challenges:**

- Volume data besar (ribuan records)
- File attachments (evidence)
- Calculated fields (achievement percentage)

**Migration Strategy:**

```bash
# Migrasi per tahun akademik
php artisan migrate:legacy iku --tahun=2023
php artisan migrate:legacy iku --tahun=2024

# Migrasi file evidence
php artisan migrate:legacy iku-files --tahun=2024
```

**File Migration:**

```php
// Copy files dari storage lama ke baru
Storage::disk('legacy')->copy(
    'iku/evidence/old_file.pdf',
    'iku/evidence/new_file.pdf'
);
```

**Success Criteria:**

- ✅ IKU data 3 tahun terakhir termigrasi
- ✅ Target & progress data lengkap
- ✅ File evidence accessible
- ✅ Dashboard IKU menampilkan data historis

---

### **PHASE 4: TRANSACTIONAL DATA - AKREDITASI** (7-10 Hari)

**Tujuan:** Migrasi data akreditasi

**Priority:** HIGH (Data penting untuk compliance)

**Tables to Migrate:**

1. `periode_akreditasi_old` → `periode_akreditasis`
2. `butir_akreditasi_old` → `butir_akreditasis`
3. `pengisian_butir_old` → `pengisian_butirs`
4. `dokumen_akreditasi_old` → `dokumen_akreditasis`

**Challenges:**

- Struktur butir hierarchical (parent-child)
- Rich text content (HTML formatting)
- Large documents (PDF, Word)
- Version history

**Migration Strategy:**

```bash
# Migrasi per periode
php artisan migrate:legacy akreditasi --periode=2023

# Migrasi dokumen (heavy)
php artisan migrate:legacy akreditasi-docs --periode=2023 --queue
```

**Queue Jobs:**

```php
// Untuk dokumen besar, gunakan queue
dispatch(new MigrateAkreditasiDocuments($periodeId))
    ->onQueue('migrations');
```

**Success Criteria:**

- ✅ Periode akreditasi termigrasi
- ✅ Butir hierarchy intact
- ✅ Pengisian content preserved
- ✅ Dokumen accessible & downloadable

---

### **PHASE 5: TRANSACTIONAL DATA - AUDIT** (5-7 Hari)

**Tujuan:** Migrasi data audit

**Priority:** MEDIUM

**Tables to Migrate:**

1. `audit_plan_old` → `audit_plans`
2. `audit_finding_old` → `audit_findings`
3. `rtl_old` → `rtls`
4. `rtl_progress_old` → `rtl_progress`

**Success Criteria:**

- ✅ Audit records termigrasi
- ✅ Findings & RTL linked correctly
- ✅ Evidence files accessible

---

### **PHASE 6: TRANSACTIONAL DATA - DOKUMEN** (5-7 Hari)

**Tujuan:** Migrasi document management

**Priority:** MEDIUM

**Tables to Migrate:**

1. `documents_old` → `documents`
2. `document_versions_old` → `document_versions`
3. `document_shares_old` → `document_shares`

**File Migration:**

```bash
# Rsync untuk copy bulk files
rsync -avz /old_storage/documents/ /new_storage/documents/
```

**Success Criteria:**

- ✅ Dokumen termigrasi dengan version history
- ✅ File accessible
- ✅ Sharing permissions preserved

---

### **PHASE 7: OPTIONAL DATA - KUESIONER & SPMI** (3-5 Hari)

**Tujuan:** Migrasi data survey dan SPMI (jika ada)

**Priority:** LOW (Data baru bisa dibuat fresh)

**Decision Point:**

- Jika data historis penting → Migrasi
- Jika tidak → Skip, mulai fresh

**Tables to Migrate:**

1. `surveys_old` → `surveys`
2. `survey_responses_old` → `survey_responses`
3. `spmi_standards_old` → `spmi_standards`

---

### **PHASE 8: VALIDATION & CLEANUP** (3-5 Hari)

**Tujuan:** Validasi menyeluruh dan cleanup

**Tasks:**

- [ ] Run full validation suite
- [ ] Compare record counts (old vs new)
- [ ] Test all features dengan data migrasi
- [ ] User acceptance testing (UAT)
- [ ] Performance testing
- [ ] Fix data inconsistencies
- [ ] Archive legacy database (read-only)

**Validation Commands:**

```bash
# Compare all tables
php artisan migrate:compare-all

# Generate migration report
php artisan migrate:report --export=pdf
```

**Success Criteria:**

- ✅ 100% data integrity
- ✅ All features working
- ✅ Performance acceptable
- ✅ Users satisfied

---

### **PHASE 9: GO-LIVE & MONITORING** (Ongoing)

**Tujuan:** Production deployment dan monitoring

**Tasks:**

- [ ] Deploy ke production
- [ ] Monitor error logs
- [ ] Monitor performance
- [ ] User support & training
- [ ] Bug fixes
- [ ] Keep legacy DB as backup (3-6 bulan)

**Monitoring:**

```bash
# Check migration logs
tail -f storage/logs/migration.log

# Monitor database size
php artisan db:size

# Check data integrity
php artisan migrate:health-check
```

---

## 💻 TECHNICAL IMPLEMENTATION

### 1. Database Configuration

**File: `config/database.php`**

```php
'connections' => [
    // Database Baru (Primary)
    'pgsql' => [
        'driver' => 'pgsql',
        'url' => env('DATABASE_URL'),
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '5432'),
        'database' => env('DB_DATABASE', 'sim_pm_new'),
        'username' => env('DB_USERNAME', 'postgres'),
        'password' => env('DB_PASSWORD', ''),
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'schema' => 'public',
        'sslmode' => 'prefer',
    ],

    // Database Legacy (Secondary)
    'legacy' => [
        'driver' => env('LEGACY_DB_CONNECTION', 'mysql'),
        'host' => env('LEGACY_DB_HOST', '127.0.0.1'),
        'port' => env('LEGACY_DB_PORT', '3306'),
        'database' => env('LEGACY_DB_DATABASE', 'sim_pm_old'),
        'username' => env('LEGACY_DB_USERNAME', 'root'),
        'password' => env('LEGACY_DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'strict' => false, // Important untuk compatibility
        'engine' => null,
    ],
],
```

### 2. Legacy Models

**Folder Structure:**

```
app/
├── Legacy/
│   ├── Models/
│   │   ├── LegacyUser.php
│   │   ├── LegacyUnitKerja.php
│   │   ├── LegacyProdi.php
│   │   └── ...
│   ├── Services/
│   │   ├── UserMigrationService.php
│   │   ├── MasterDataMigrationService.php
│   │   └── ...
│   └── Mappers/
│       ├── UserMapper.php
│       ├── ProdiMapper.php
│       └── ...
```

**Example: Legacy User Model**

**File: `app/Legacy/Models/LegacyUser.php`**

```php
<?php

namespace App\Legacy\Models;

use Illuminate\Database\Eloquent\Model;

class LegacyUser extends Model
{
    protected $connection = 'legacy';
    protected $table = 'users_old'; // Nama tabel di DB lama
    protected $primaryKey = 'id_user'; // Primary key lama

    // Disable timestamps jika format berbeda
    public $timestamps = false;

    protected $fillable = [
        'nama_lengkap',
        'email_user',
        'password_hash',
        'nip_pegawai',
        'nidn_dosen',
        'no_hp',
        'alamat_lengkap',
        'id_unit_kerja',
        'id_jabatan',
        'status_aktif',
    ];

    // Relationships dengan tabel legacy lainnya
    public function unitKerja()
    {
        return $this->belongsTo(LegacyUnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function jabatan()
    {
        return $this->belongsTo(LegacyJabatan::class, 'id_jabatan', 'id_jabatan');
    }

    // Method untuk transform ke format baru
    public function toNewFormat(): array
    {
        return [
            'name' => $this->nama_lengkap,
            'email' => strtolower(trim($this->email_user)),
            'password' => $this->password_hash, // Atau re-hash jika perlu
            'nip' => $this->nip_pegawai,
            'nidn' => $this->nidn_dosen,
            'phone' => $this->no_hp,
            'address' => $this->alamat_lengkap,
            'unit_kerja_id' => $this->mapUnitKerjaId($this->id_unit_kerja),
            'jabatan_id' => $this->mapJabatanId($this->id_jabatan),
            'is_active' => (bool) $this->status_aktif,
            'created_at' => $this->created_date ?? now(),
            'updated_at' => $this->modified_date ?? now(),
        ];
    }

    // Helper untuk mapping ID lama ke ID baru
    private function mapUnitKerjaId($oldId)
    {
        return \App\Models\MigrationMapping::getNewId('unit_kerjas', $oldId);
    }

    private function mapJabatanId($oldId)
    {
        return \App\Models\MigrationMapping::getNewId('jabatans', $oldId);
    }
}
```

### 3. Migration Mapping Table

**Migration: `create_migration_mappings_table.php`**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('migration_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('table_name'); // Nama tabel (users, unit_kerjas, etc)
            $table->string('old_id'); // ID dari database lama
            $table->unsignedBigInteger('new_id'); // ID di database baru
            $table->json('metadata')->nullable(); // Info tambahan
            $table->timestamps();

            // Indexes untuk performa
            $table->index(['table_name', 'old_id']);
            $table->unique(['table_name', 'old_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('migration_mappings');
    }
};
```

**Model: `app/Models/MigrationMapping.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MigrationMapping extends Model
{
    protected $fillable = ['table_name', 'old_id', 'new_id', 'metadata'];
    protected $casts = ['metadata' => 'array'];

    // Helper method untuk get new ID
    public static function getNewId(string $table, $oldId)
    {
        $mapping = self::where('table_name', $table)
            ->where('old_id', $oldId)
            ->first();

        return $mapping ? $mapping->new_id : null;
    }

    // Helper method untuk save mapping
    public static function saveMapping(string $table, $oldId, $newId, array $metadata = [])
    {
        return self::updateOrCreate(
            ['table_name' => $table, 'old_id' => $oldId],
            ['new_id' => $newId, 'metadata' => $metadata]
        );
    }
}
```

### 4. Migration Service

**File: `app/Legacy/Services/UserMigrationService.php`**

```php
<?php

namespace App\Legacy\Services;

use App\Legacy\Models\LegacyUser;
use App\Models\User;
use App\Models\MigrationMapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UserMigrationService
{
    protected $dryRun = false;
    protected $stats = [
        'total' => 0,
        'success' => 0,
        'failed' => 0,
        'skipped' => 0,
    ];

    public function setDryRun(bool $dryRun)
    {
        $this->dryRun = $dryRun;
        return $this;
    }

    /**
     * Migrasi single user
     */
    public function migrateUser($legacyUserId): ?User
    {
        DB::beginTransaction();

        try {
            // Ambil data dari DB lama
            $legacyUser = LegacyUser::on('legacy')
                ->with(['unitKerja', 'jabatan'])
                ->find($legacyUserId);

            if (!$legacyUser) {
                throw new \Exception("Legacy user not found: {$legacyUserId}");
            }

            // Check apakah sudah pernah dimigrasi
            $existingMapping = MigrationMapping::where('table_name', 'users')
                ->where('old_id', $legacyUserId)
                ->first();

            if ($existingMapping) {
                Log::info("User already migrated, skipping", [
                    'old_id' => $legacyUserId,
                    'new_id' => $existingMapping->new_id
                ]);
                $this->stats['skipped']++;
                DB::rollBack();
                return User::find($existingMapping->new_id);
            }

            // Validasi data
            $this->validateUser($legacyUser);

            // Transform ke format baru
            $newData = $legacyUser->toNewFormat();

            // Dry run: hanya preview, tidak save
            if ($this->dryRun) {
                Log::info("DRY RUN - Would migrate user", [
                    'old_id' => $legacyUserId,
                    'data' => $newData
                ]);
                DB::rollBack();
                return null;
            }

            // Simpan ke DB baru
            $newUser = User::create($newData);

            // Migrasi roles (jika ada)
            $this->migrateUserRoles($legacyUser, $newUser);

            // Save mapping
            MigrationMapping::saveMapping('users', $legacyUserId, $newUser->id, [
                'migrated_at' => now(),
                'legacy_email' => $legacyUser->email_user,
            ]);

            $this->stats['success']++;

            Log::info("User migrated successfully", [
                'old_id' => $legacyUserId,
                'new_id' => $newUser->id,
                'email' => $newUser->email,
            ]);

            DB::commit();
            return $newUser;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->stats['failed']++;

            Log::error("User migration failed", [
                'old_id' => $legacyUserId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Migrasi batch users
     */
    public function migrateBatch(int $limit = 100, int $offset = 0): array
    {
        $legacyUsers = LegacyUser::on('legacy')
            ->offset($offset)
            ->limit($limit)
            ->get();

        $this->stats['total'] = $legacyUsers->count();

        foreach ($legacyUsers as $legacyUser) {
            try {
                $this->migrateUser($legacyUser->id_user);
            } catch (\Exception $e) {
                // Continue dengan user berikutnya
                continue;
            }
        }

        return $this->stats;
    }

    /**
     * Migrasi semua users
     */
    public function migrateAll(): array
    {
        $total = LegacyUser::on('legacy')->count();
        $batchSize = 100;
        $batches = ceil($total / $batchSize);

        Log::info("Starting full user migration", [
            'total_users' => $total,
            'batches' => $batches,
        ]);

        for ($i = 0; $i < $batches; $i++) {
            $offset = $i * $batchSize;
            $this->migrateBatch($batchSize, $offset);

            Log::info("Batch completed", [
                'batch' => $i + 1,
                'of' => $batches,
                'stats' => $this->stats,
            ]);
        }

        return $this->stats;
    }

    /**
     * Validasi data user sebelum migrasi
     */
    protected function validateUser(LegacyUser $user): void
    {
        $errors = [];

        if (empty($user->email_user)) {
            $errors[] = "Email is required";
        }

        if (empty($user->nama_lengkap)) {
            $errors[] = "Name is required";
        }

        // Check email unique di DB baru
        $existingUser = User::where('email', $user->email_user)->first();
        if ($existingUser) {
            $errors[] = "Email already exists in new database";
        }

        if (!empty($errors)) {
            throw new \Exception("Validation failed: " . implode(', ', $errors));
        }
    }

    /**
     * Migrasi user roles
     */
    protected function migrateUserRoles(LegacyUser $legacyUser, User $newUser): void
    {
        // Implementasi tergantung struktur roles di DB lama
        // Contoh sederhana:

        // Jika ada tabel user_roles_old
        $legacyRoles = DB::connection('legacy')
            ->table('user_roles_old')
            ->where('id_user', $legacyUser->id_user)
            ->get();

        foreach ($legacyRoles as $legacyRole) {
            // Map role lama ke role baru
            $newRoleId = $this->mapRoleId($legacyRole->id_role);

            if ($newRoleId) {
                $newUser->roles()->attach($newRoleId);
            }
        }
    }

    /**
     * Map role ID lama ke baru
     */
    protected function mapRoleId($oldRoleId)
    {
        return MigrationMapping::getNewId('roles', $oldRoleId);
    }

    /**
     * Get migration statistics
     */
    public function getStats(): array
    {
        return $this->stats;
    }
}
```

### 5. Data Mapper Classes

**File: `app/Legacy/Mappers/UserMapper.php`**

```php
<?php

namespace App\Legacy\Mappers;

class UserMapper
{
    /**
     * Field mapping dari struktur lama ke baru
     */
    protected static $fieldMapping = [
        'id_user' => 'id',
        'nama_lengkap' => 'name',
        'email_user' => 'email',
        'password_hash' => 'password',
        'nip_pegawai' => 'nip',
        'nidn_dosen' => 'nidn',
        'no_hp' => 'phone',
        'alamat_lengkap' => 'address',
        'id_unit_kerja' => 'unit_kerja_id',
        'id_jabatan' => 'jabatan_id',
        'status_aktif' => 'is_active',
        'created_date' => 'created_at',
        'modified_date' => 'updated_at',
    ];

    /**
     * Map data dari format lama ke baru
     */
    public static function map(array $legacyData): array
    {
        $mapped = [];

        foreach (self::$fieldMapping as $oldField => $newField) {
            if (isset($legacyData[$oldField])) {
                $mapped[$newField] = self::transformValue(
                    $newField,
                    $legacyData[$oldField]
                );
            }
        }

        return $mapped;
    }

    /**
     * Transform value berdasarkan field type
     */
    protected static function transformValue(string $field, $value)
    {
        return match($field) {
            'email' => strtolower(trim($value)),
            'is_active' => (bool) $value,
            'phone' => self::formatPhone($value),
            'created_at', 'updated_at' => self::formatDate($value),
            default => $value,
        };
    }

    /**
     * Format phone number
     */
    protected static function formatPhone($phone): ?string
    {
        if (empty($phone)) return null;

        // Remove non-numeric
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Add +62 if starts with 0
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }

    /**
     * Format date
     */
    protected static function formatDate($date)
    {
        if (empty($date)) return now();

        try {
            return \Carbon\Carbon::parse($date);
        } catch (\Exception $e) {
            return now();
        }
    }
}
```

---

## 🎮 MIGRATION COMMANDS

### Artisan Command Structure

**File: `app/Console/Commands/MigrateFromLegacy.php`**

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Legacy\Services\UserMigrationService;
use App\Legacy\Services\MasterDataMigrationService;

class MigrateFromLegacy extends Command
{
    protected $signature = 'migrate:legacy
                            {module : Module to migrate (users, unit-kerja, prodi, etc)}
                            {--batch=100 : Number of records per batch}
                            {--offset=0 : Starting offset}
                            {--dry-run : Test without saving}
                            {--force : Skip confirmation}';

    protected $description = 'Migrate data from legacy database to new structure';

    public function handle()
    {
        $module = $this->argument('module');
        $batch = (int) $this->option('batch');
        $offset = (int) $this->option('offset');
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        // Confirmation
        if (!$force && !$dryRun) {
            if (!$this->confirm("Are you sure you want to migrate {$module}?")) {
                $this->info('Migration cancelled.');
                return 0;
            }
        }

        $this->info("Starting migration: {$module}");
        if ($dryRun) {
            $this->warn("DRY RUN MODE - No data will be saved");
        }

        try {
            $stats = match($module) {
                'users' => $this->migrateUsers($batch, $offset, $dryRun),
                'unit-kerja' => $this->migrateUnitKerja($batch, $offset, $dryRun),
                'prodi' => $this->migrateProdi($batch, $offset, $dryRun),
                'jabatan' => $this->migrateJabatan($batch, $offset, $dryRun),
                'tahun-akademik' => $this->migrateTahunAkademik($batch, $offset, $dryRun),
                'master-data' => $this->migrateMasterData($batch, $offset, $dryRun),
                'all' => $this->migrateAll($batch, $offset, $dryRun),
                default => throw new \Exception("Unknown module: {$module}"),
            };

            $this->displayStats($stats);
            $this->info("Migration completed successfully!");

            return 0;

        } catch (\Exception $e) {
            $this->error("Migration failed: " . $e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }

    protected function migrateUsers($batch, $offset, $dryRun)
    {
        $service = new UserMigrationService();
        $service->setDryRun($dryRun);

        $this->info("Migrating users...");
        $this->withProgressBar(
            range($offset, $offset + $batch),
            fn() => null
        );

        return $service->migrateBatch($batch, $offset);
    }

    protected function migrateUnitKerja($batch, $offset, $dryRun)
    {
        $service = new MasterDataMigrationService();
        $service->setDryRun($dryRun);

        $this->info("Migrating unit kerja...");
        return $service->migrateUnitKerja($batch, $offset);
    }

    protected function migrateProdi($batch, $offset, $dryRun)
    {
        $service = new MasterDataMigrationService();
        $service->setDryRun($dryRun);

        $this->info("Migrating program studi...");
        return $service->migrateProdi($batch, $offset);
    }

    protected function migrateJabatan($batch, $offset, $dryRun)
    {
        $service = new MasterDataMigrationService();
        $service->setDryRun($dryRun);

        $this->info("Migrating jabatan...");
        return $service->migrateJabatan($batch, $offset);
    }

    protected function migrateTahunAkademik($batch, $offset, $dryRun)
    {
        $service = new MasterDataMigrationService();
        $service->setDryRun($dryRun);

        $this->info("Migrating tahun akademik...");
        return $service->migrateTahunAkademik($batch, $offset);
    }

    protected function migrateMasterData($batch, $offset, $dryRun)
    {
        $this->info("Migrating all master data...");

        $stats = [
            'unit_kerja' => $this->migrateUnitKerja($batch, $offset, $dryRun),
            'prodi' => $this->migrateProdi($batch, $offset, $dryRun),
            'jabatan' => $this->migrateJabatan($batch, $offset, $dryRun),
            'tahun_akademik' => $this->migrateTahunAkademik($batch, $offset, $dryRun),
        ];

        return $stats;
    }

    protected function migrateAll($batch, $offset, $dryRun)
    {
        $this->info("Migrating ALL modules...");

        $stats = [
            'users' => $this->migrateUsers($batch, $offset, $dryRun),
            'master_data' => $this->migrateMasterData($batch, $offset, $dryRun),
            // Add more modules as needed
        ];

        return $stats;
    }

    protected function displayStats($stats)
    {
        $this->newLine();
        $this->info("=== Migration Statistics ===");

        if (isset($stats['total'])) {
            // Single module stats
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Total', $stats['total']],
                    ['Success', $stats['success']],
                    ['Failed', $stats['failed']],
                    ['Skipped', $stats['skipped']],
                ]
            );
        } else {
            // Multiple modules stats
            foreach ($stats as $module => $moduleStats) {
                $this->info("\n{$module}:");
                $this->table(
                    ['Metric', 'Count'],
                    [
                        ['Total', $moduleStats['total']],
                        ['Success', $moduleStats['success']],
                        ['Failed', $moduleStats['failed']],
                        ['Skipped', $moduleStats['skipped']],
                    ]
                );
            }
        }
    }
}
```

### Command Usage Examples

```bash
# 1. DRY RUN - Test tanpa save (RECOMMENDED FIRST!)
php artisan migrate:legacy users --dry-run

# 2. Migrasi users dengan batch 50
php artisan migrate:legacy users --batch=50

# 3. Migrasi users mulai dari offset 100
php artisan migrate:legacy users --batch=50 --offset=100

# 4. Migrasi unit kerja
php artisan migrate:legacy unit-kerja

# 5. Migrasi semua master data
php artisan migrate:legacy master-data

# 6. Migrasi semua modul (HATI-HATI!)
php artisan migrate:legacy all --force

# 7. Migrasi dengan progress bar
php artisan migrate:legacy users --batch=100 -v
```

### Additional Helper Commands

**File: `app/Console/Commands/MigrationAnalyze.php`**

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrationAnalyze extends Command
{
    protected $signature = 'migrate:analyze {table}';
    protected $description = 'Analyze legacy table before migration';

    public function handle()
    {
        $table = $this->argument('table');

        $this->info("Analyzing table: {$table}");

        // Count records
        $count = DB::connection('legacy')->table($table)->count();
        $this->info("Total records: {$count}");

        // Check for NULL values
        $columns = DB::connection('legacy')
            ->getSchemaBuilder()
            ->getColumnListing($table);

        $this->info("\nChecking for NULL values:");
        foreach ($columns as $column) {
            $nullCount = DB::connection('legacy')
                ->table($table)
                ->whereNull($column)
                ->count();

            if ($nullCount > 0) {
                $this->warn("  {$column}: {$nullCount} NULL values");
            }
        }

        // Check for duplicates (if email column exists)
        if (in_array('email', $columns) || in_array('email_user', $columns)) {
            $emailCol = in_array('email', $columns) ? 'email' : 'email_user';
            $duplicates = DB::connection('legacy')
                ->table($table)
                ->select($emailCol, DB::raw('COUNT(*) as count'))
                ->groupBy($emailCol)
                ->having('count', '>', 1)
                ->get();

            if ($duplicates->count() > 0) {
                $this->warn("\nDuplicate emails found: {$duplicates->count()}");
            }
        }

        return 0;
    }
}
```

**File: `app/Console/Commands/MigrationValidate.php`**

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\MigrationMapping;

class MigrationValidate extends Command
{
    protected $signature = 'migrate:validate {module}';
    protected $description = 'Validate migrated data';

    public function handle()
    {
        $module = $this->argument('module');

        $this->info("Validating migration: {$module}");

        $result = match($module) {
            'users' => $this->validateUsers(),
            'unit-kerja' => $this->validateUnitKerja(),
            default => throw new \Exception("Unknown module: {$module}"),
        };

        if ($result['success']) {
            $this->info("✓ Validation passed!");
        } else {
            $this->error("✗ Validation failed!");
            foreach ($result['errors'] as $error) {
                $this->error("  - {$error}");
            }
        }

        return $result['success'] ? 0 : 1;
    }

    protected function validateUsers()
    {
        $errors = [];

        // Count comparison
        $legacyCount = DB::connection('legacy')->table('users_old')->count();
        $newCount = DB::table('users')->count();

        $this->info("Legacy count: {$legacyCount}");
        $this->info("New count: {$newCount}");

        if ($legacyCount != $newCount) {
            $errors[] = "Record count mismatch: {$legacyCount} vs {$newCount}";
        }

        // Check mappings
        $mappingCount = MigrationMapping::where('table_name', 'users')->count();
        $this->info("Mapping count: {$mappingCount}");

        if ($mappingCount != $newCount) {
            $errors[] = "Mapping count mismatch";
        }

        // Sample data check
        $sample = DB::connection('legacy')->table('users_old')->first();
        if ($sample) {
            $mapping = MigrationMapping::where('table_name', 'users')
                ->where('old_id', $sample->id_user)
                ->first();

            if (!$mapping) {
                $errors[] = "Sample record not migrated";
            }
        }

        return [
            'success' => empty($errors),
            'errors' => $errors,
        ];
    }

    protected function validateUnitKerja()
    {
        // Similar validation logic
        return ['success' => true, 'errors' => []];
    }
}
```

**File: `app/Console/Commands/MigrationRollback.php`**

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MigrationMapping;
use App\Models\User;

class MigrationRollback extends Command
{
    protected $signature = 'migrate:rollback {module} {--force}';
    protected $description = 'Rollback migration';

    public function handle()
    {
        $module = $this->argument('module');
        $force = $this->option('force');

        if (!$force) {
            if (!$this->confirm("Are you sure you want to rollback {$module}?")) {
                $this->info('Rollback cancelled.');
                return 0;
            }
        }

        $this->warn("Rolling back migration: {$module}");

        match($module) {
            'users' => $this->rollbackUsers(),
            default => throw new \Exception("Unknown module: {$module}"),
        };

        $this->info("Rollback completed!");
        return 0;
    }

    protected function rollbackUsers()
    {
        $mappings = MigrationMapping::where('table_name', 'users')->get();

        $this->info("Found {$mappings->count()} users to rollback");

        foreach ($mappings as $mapping) {
            // Delete user
            User::where('id', $mapping->new_id)->delete();

            // Delete mapping
            $mapping->delete();
        }

        $this->info("Deleted {$mappings->count()} users");
    }
}
```

---

## 📊 DATA MAPPING CONFIGURATION

### Mapping Configuration File

**File: `config/migration.php`**

```php
<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Legacy Database Connection
    |--------------------------------------------------------------------------
    */
    'legacy_connection' => env('LEGACY_DB_CONNECTION', 'legacy'),

    /*
    |--------------------------------------------------------------------------
    | Migration Batch Size
    |--------------------------------------------------------------------------
    */
    'batch_size' => env('MIGRATION_BATCH_SIZE', 100),

    /*
    |--------------------------------------------------------------------------
    | Table Mappings
    |--------------------------------------------------------------------------
    | Map legacy table names to new table names
    */
    'table_mappings' => [
        'users_old' => 'users',
        'unit_kerja_old' => 'unit_kerjas',
        'program_studi_old' => 'program_studis',
        'jabatan_old' => 'jabatans',
        'tahun_akademik_old' => 'tahun_akademiks',
        'iku_old' => 'ikus',
        'iku_target_old' => 'iku_targets',
        'periode_akreditasi_old' => 'periode_akreditasis',
        'butir_akreditasi_old' => 'butir_akreditasis',
        'dokumen_old' => 'documents',
    ],

    /*
    |--------------------------------------------------------------------------
    | Field Mappings
    |--------------------------------------------------------------------------
    | Map legacy field names to new field names per table
    */
    'field_mappings' => [
        'users' => [
            'id_user' => 'id',
            'nama_lengkap' => 'name',
            'email_user' => 'email',
            'password_hash' => 'password',
            'nip_pegawai' => 'nip',
            'nidn_dosen' => 'nidn',
            'no_hp' => 'phone',
            'alamat_lengkap' => 'address',
            'id_unit_kerja' => 'unit_kerja_id',
            'id_jabatan' => 'jabatan_id',
            'status_aktif' => 'is_active',
            'created_date' => 'created_at',
            'modified_date' => 'updated_at',
        ],

        'unit_kerjas' => [
            'id_unit_kerja' => 'id',
            'kode_unit' => 'kode',
            'nama_unit' => 'nama',
            'jenis_unit' => 'jenis',
            'id_parent' => 'parent_id',
            'status_aktif' => 'is_active',
        ],

        'program_studis' => [
            'id_prodi' => 'id',
            'kode_prodi' => 'kode',
            'nama_prodi' => 'nama',
            'jenjang_pendidikan' => 'jenjang',
            'id_unit_kerja' => 'unit_kerja_id',
            'akreditasi_terakhir' => 'akreditasi',
            'status_aktif' => 'is_active',
        ],

        'jabatans' => [
            'id_jabatan' => 'id',
            'kode_jabatan' => 'kode',
            'nama_jabatan' => 'nama',
            'kategori_jabatan' => 'kategori',
            'level_jabatan' => 'level',
            'status_aktif' => 'is_active',
        ],

        'tahun_akademiks' => [
            'id_tahun' => 'id',
            'kode_tahun' => 'kode',
            'nama_tahun' => 'nama',
            'semester_aktif' => 'semester',
            'tanggal_mulai' => 'tanggal_mulai',
            'tanggal_selesai' => 'tanggal_selesai',
            'status_aktif' => 'is_active',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Value Transformations
    |--------------------------------------------------------------------------
    | Define how to transform values during migration
    */
    'transformations' => [
        'users' => [
            'email' => 'lowercase|trim',
            'is_active' => 'boolean',
            'phone' => 'phone_format',
            'created_at' => 'date',
            'updated_at' => 'date',
        ],

        'unit_kerjas' => [
            'is_active' => 'boolean',
            'jenis' => 'lowercase',
        ],

        'program_studis' => [
            'is_active' => 'boolean',
            'jenjang' => 'uppercase',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Order
    |--------------------------------------------------------------------------
    | Define the order of migration (important for foreign keys)
    */
    'migration_order' => [
        'users',
        'unit_kerjas',
        'program_studis',
        'jabatans',
        'tahun_akademiks',
        'ikus',
        'iku_targets',
        'periode_akreditasis',
        'butir_akreditasis',
        'documents',
    ],

    /*
    |--------------------------------------------------------------------------
    | Skip Tables
    |--------------------------------------------------------------------------
    | Tables to skip during migration
    */
    'skip_tables' => [
        'migrations',
        'password_resets',
        'failed_jobs',
        'sessions',
        'cache',
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation Rules
    |--------------------------------------------------------------------------
    | Validation rules for migrated data
    */
    'validation_rules' => [
        'users' => [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nip' => 'nullable|string|max:50',
            'nidn' => 'nullable|string|max:50',
        ],

        'unit_kerjas' => [
            'kode' => 'required|string|max:20|unique:unit_kerjas,kode',
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:universitas,fakultas,jurusan,prodi,unit',
        ],
    ],
];
```

---

## ✅ TESTING & VALIDATION

### Testing Strategy

#### 1. Unit Tests for Migration Services

**File: `tests/Unit/UserMigrationServiceTest.php`**

```php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Legacy\Services\UserMigrationService;
use App\Legacy\Models\LegacyUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserMigrationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new UserMigrationService();
    }

    /** @test */
    public function it_can_migrate_single_user()
    {
        // Create legacy user
        $legacyUser = LegacyUser::factory()->create();

        // Migrate
        $newUser = $this->service->migrateUser($legacyUser->id_user);

        // Assert
        $this->assertInstanceOf(User::class, $newUser);
        $this->assertEquals($legacyUser->email_user, $newUser->email);
        $this->assertDatabaseHas('users', ['email' => $newUser->email]);
    }

    /** @test */
    public function it_skips_already_migrated_users()
    {
        $legacyUser = LegacyUser::factory()->create();

        // First migration
        $this->service->migrateUser($legacyUser->id_user);

        // Second migration (should skip)
        $stats = $this->service->migrateBatch(1, 0);

        $this->assertEquals(1, $stats['skipped']);
    }

    /** @test */
    public function it_validates_required_fields()
    {
        $legacyUser = LegacyUser::factory()->create(['email_user' => null]);

        $this->expectException(\Exception::class);
        $this->service->migrateUser($legacyUser->id_user);
    }

    /** @test */
    public function it_transforms_data_correctly()
    {
        $legacyUser = LegacyUser::factory()->create([
            'email_user' => 'TEST@EXAMPLE.COM',
            'status_aktif' => 1,
        ]);

        $newUser = $this->service->migrateUser($legacyUser->id_user);

        $this->assertEquals('test@example.com', $newUser->email); // Lowercase
        $this->assertTrue($newUser->is_active); // Boolean
    }
}
```

#### 2. Integration Tests

**File: `tests/Feature/MigrationCommandTest.php`**

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MigrationCommandTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_run_dry_run_migration()
    {
        $this->artisan('migrate:legacy users --dry-run')
            ->expectsOutput('DRY RUN MODE - No data will be saved')
            ->assertExitCode(0);
    }

    /** @test */
    public function it_can_analyze_legacy_table()
    {
        $this->artisan('migrate:analyze users_old')
            ->expectsOutput('Analyzing table: users_old')
            ->assertExitCode(0);
    }

    /** @test */
    public function it_can_validate_migration()
    {
        // Run migration first
        $this->artisan('migrate:legacy users --batch=10');

        // Then validate
        $this->artisan('migrate:validate users')
            ->expectsOutput('✓ Validation passed!')
            ->assertExitCode(0);
    }
}
```

#### 3. Data Validation Checklist

**Pre-Migration Validation:**

- [ ] All required fields have values
- [ ] No duplicate emails
- [ ] Foreign keys exist in parent tables
- [ ] Date formats are valid
- [ ] Phone numbers are valid
- [ ] No orphaned records

**Post-Migration Validation:**

- [ ] Record counts match (old vs new)
- [ ] All mappings created
- [ ] Foreign key relationships intact
- [ ] Sample data spot check
- [ ] No data loss
- [ ] Calculated fields correct

#### 4. Validation Scripts

**File: `scripts/validate-migration.sh`**

```bash
#!/bin/bash

echo "=== Migration Validation Script ==="
echo ""

# Count comparison
echo "1. Comparing record counts..."
php artisan migrate:validate users
php artisan migrate:validate unit-kerja
php artisan migrate:validate prodi

# Data integrity
echo ""
echo "2. Checking data integrity..."
php artisan tinker --execute="
    \$orphans = \App\Models\User::whereNotNull('unit_kerja_id')
        ->whereDoesntHave('unitKerja')
        ->count();
    echo 'Orphaned users: ' . \$orphans;
"

# Sample data check
echo ""
echo "3. Sample data verification..."
php artisan tinker --execute="
    \$legacy = \App\Legacy\Models\LegacyUser::first();
    \$mapping = \App\Models\MigrationMapping::where('table_name', 'users')
        ->where('old_id', \$legacy->id_user)
        ->first();
    \$new = \App\Models\User::find(\$mapping->new_id);
    echo 'Legacy email: ' . \$legacy->email_user . PHP_EOL;
    echo 'New email: ' . \$new->email . PHP_EOL;
    echo 'Match: ' . (\$legacy->email_user === \$new->email ? 'YES' : 'NO');
"

echo ""
echo "=== Validation Complete ==="
```

---

## 🔙 ROLLBACK STRATEGY

### Rollback Plan

#### Level 1: Single Record Rollback

```php
// Rollback single user
$mapping = MigrationMapping::where('table_name', 'users')
    ->where('old_id', 123)
    ->first();

if ($mapping) {
    User::find($mapping->new_id)->delete();
    $mapping->delete();
}
```

#### Level 2: Batch Rollback

```bash
# Rollback last 100 users
php artisan migrate:rollback users --batch=100
```

#### Level 3: Full Module Rollback

```bash
# Rollback all users
php artisan migrate:rollback users --force
```

#### Level 4: Complete Rollback

```bash
# Rollback everything
php artisan migrate:rollback all --force

# Or restore from backup
php artisan db:restore backup_new_20251201.sql
```

### Backup Before Migration

**Always backup before migration:**

```bash
# 1. Backup database baru
php artisan backup:database

# 2. Backup files
php artisan backup:files

# 3. Export migration mappings
php artisan migrate:export-mappings > mappings_backup.json
```

### Recovery Procedures

**If migration fails:**

1. **Stop migration immediately**

   ```bash
   # Kill running migration
   php artisan queue:clear
   ```

2. **Check logs**

   ```bash
   tail -f storage/logs/migration.log
   ```

3. **Rollback failed batch**

   ```bash
   php artisan migrate:rollback users --batch=last
   ```

4. **Fix issues and retry**
   ```bash
   # Fix data issues in legacy DB
   # Then retry migration
   php artisan migrate:legacy users --offset=100
   ```

---

## 📈 MONITORING & TROUBLESHOOTING

### Monitoring Dashboard

**Create migration monitoring table:**

```php
Schema::create('migration_logs', function (Blueprint $table) {
    $table->id();
    $table->string('module'); // users, prodi, etc
    $table->string('action'); // migrate, rollback, validate
    $table->integer('batch_size')->nullable();
    $table->integer('records_processed')->default(0);
    $table->integer('records_success')->default(0);
    $table->integer('records_failed')->default(0);
    $table->integer('records_skipped')->default(0);
    $table->text('errors')->nullable();
    $table->timestamp('started_at');
    $table->timestamp('completed_at')->nullable();
    $table->integer('duration_seconds')->nullable();
    $table->string('status'); // running, completed, failed
    $table->timestamps();
});
```

### Real-time Monitoring

**File: `app/Console/Commands/MigrationMonitor.php`**

```bash
# Monitor migration progress
php artisan migrate:monitor

# Output:
# Module: users
# Status: Running
# Progress: 450/1250 (36%)
# Success: 445
# Failed: 5
# Duration: 2m 15s
# ETA: 4m 30s
```

### Common Issues & Solutions

#### Issue 1: Connection Timeout

**Problem:** Migration timeout untuk data besar

**Solution:**

```php
// Increase timeout
DB::connection('legacy')->getPdo()
    ->setAttribute(PDO::ATTR_TIMEOUT, 300);

// Or use queue
dispatch(new MigrateLargeDataset($params))
    ->onQueue('migrations');
```

#### Issue 2: Memory Limit

**Problem:** PHP memory exhausted

**Solution:**

```php
// Use chunk instead of get()
LegacyUser::on('legacy')
    ->chunk(100, function ($users) {
        foreach ($users as $user) {
            $this->migrateUser($user->id_user);
        }
    });
```

#### Issue 3: Foreign Key Constraint

**Problem:** Foreign key tidak ditemukan

**Solution:**

```php
// Migrasi parent dulu
$this->migrateUnitKerja(); // Parent
$this->migrateProdi(); // Child (depends on unit_kerja)

// Atau disable foreign key check sementara
DB::statement('SET FOREIGN_KEY_CHECKS=0;');
// ... migration
DB::statement('SET FOREIGN_KEY_CHECKS=1;');
```

#### Issue 4: Duplicate Data

**Problem:** Data duplikat di legacy DB

**Solution:**

```php
// Skip duplicates
try {
    $newUser = User::create($data);
} catch (\Illuminate\Database\QueryException $e) {
    if ($e->getCode() === '23000') { // Duplicate entry
        Log::warning("Duplicate entry, skipping", ['data' => $data]);
        return null;
    }
    throw $e;
}
```

#### Issue 5: Data Type Mismatch

**Problem:** Format data berbeda

**Solution:**

```php
// Transform data
$data = [
    'is_active' => (bool) $legacy->status_aktif, // TINYINT → boolean
    'created_at' => Carbon::parse($legacy->created_date), // VARCHAR → timestamp
    'phone' => $this->formatPhone($legacy->no_hp), // Format phone
];
```

### Logging Best Practices

```php
// Log setiap migration
Log::channel('migration')->info('User migrated', [
    'old_id' => $legacyUser->id_user,
    'new_id' => $newUser->id,
    'email' => $newUser->email,
    'duration' => $duration,
]);

// Log errors dengan context
Log::channel('migration')->error('Migration failed', [
    'old_id' => $legacyUser->id_user,
    'error' => $e->getMessage(),
    'trace' => $e->getTraceAsString(),
    'data' => $legacyUser->toArray(),
]);
```

**File: `config/logging.php`**

```php
'channels' => [
    'migration' => [
        'driver' => 'daily',
        'path' => storage_path('logs/migration.log'),
        'level' => 'debug',
        'days' => 30,
    ],
],
```

---

## ✅ CHECKLIST & TIMELINE

### Pre-Migration Checklist

**Week -2: Preparation**

- [ ] Backup database lama (full backup)
- [ ] Backup database baru (jika ada data)
- [ ] Backup files/storage
- [ ] Setup dual database connection
- [ ] Test koneksi ke kedua database
- [ ] Create migration_mappings table
- [ ] Create migration_logs table
- [ ] Setup logging channel
- [ ] Install dependencies

**Week -1: Analysis**

- [ ] Dokumentasi struktur tabel lama (ERD)
- [ ] List semua tabel yang akan dimigrasi
- [ ] Identifikasi field mapping
- [ ] Identifikasi relationships
- [ ] Hitung volume data per tabel
- [ ] Identifikasi data issues (NULL, duplicates, invalid)
- [ ] Create data mapping configuration
- [ ] Write migration services
- [ ] Write artisan commands
- [ ] Write tests

### Migration Execution Checklist

**Phase 0: Setup (Day 1-2)**

- [ ] Deploy migration code ke server
- [ ] Test dual connection
- [ ] Run migration:analyze untuk semua tabel
- [ ] Fix data issues di legacy DB
- [ ] Dry run untuk semua modul
- [ ] Review dry run results
- [ ] Get approval untuk proceed

**Phase 1: Users & Roles (Day 3-5)**

- [ ] Backup sebelum migrasi
- [ ] Run: `php artisan migrate:legacy users --dry-run`
- [ ] Review dry run output
- [ ] Run: `php artisan migrate:legacy users`
- [ ] Monitor progress
- [ ] Run: `php artisan migrate:validate users`
- [ ] Test login dengan credentials lama
- [ ] Test roles & permissions
- [ ] User acceptance testing
- [ ] Fix issues jika ada
- [ ] Document lessons learned

**Phase 2: Master Data (Day 6-10)**

- [ ] Backup sebelum migrasi
- [ ] Migrasi Unit Kerja (parent dulu)
- [ ] Validate Unit Kerja
- [ ] Migrasi Program Studi
- [ ] Validate Program Studi
- [ ] Migrasi Jabatan
- [ ] Validate Jabatan
- [ ] Migrasi Tahun Akademik
- [ ] Validate Tahun Akademik
- [ ] Test dropdown di aplikasi
- [ ] Test foreign key relationships
- [ ] User acceptance testing

**Phase 3: IKU Data (Day 11-17)**

- [ ] Backup sebelum migrasi
- [ ] Migrasi IKU definitions
- [ ] Migrasi IKU targets
- [ ] Migrasi IKU progress
- [ ] Migrasi file evidence
- [ ] Validate data integrity
- [ ] Test IKU dashboard
- [ ] Test calculations
- [ ] User acceptance testing

**Phase 4: Akreditasi Data (Day 18-27)**

- [ ] Backup sebelum migrasi
- [ ] Migrasi periode akreditasi
- [ ] Migrasi butir akreditasi (hierarchy)
- [ ] Migrasi pengisian butir
- [ ] Migrasi dokumen akreditasi
- [ ] Validate hierarchy structure
- [ ] Test akreditasi features
- [ ] User acceptance testing

**Phase 5: Audit Data (Day 28-34)**

- [ ] Backup sebelum migrasi
- [ ] Migrasi audit plans
- [ ] Migrasi audit findings
- [ ] Migrasi RTL
- [ ] Migrasi RTL progress
- [ ] Validate data
- [ ] Test audit features
- [ ] User acceptance testing

**Phase 6: Document Management (Day 35-41)**

- [ ] Backup sebelum migrasi
- [ ] Migrasi documents
- [ ] Migrasi document versions
- [ ] Migrasi document shares
- [ ] Copy files ke storage baru
- [ ] Validate file accessibility
- [ ] Test document features
- [ ] User acceptance testing

**Phase 7: Optional Modules (Day 42-46)**

- [ ] Decide: Migrasi atau fresh start?
- [ ] Jika migrasi: Kuesioner data
- [ ] Jika migrasi: SPMI data
- [ ] Validate
- [ ] Test features

**Phase 8: Validation & Cleanup (Day 47-51)**

- [ ] Run full validation suite
- [ ] Compare all record counts
- [ ] Test all features end-to-end
- [ ] Performance testing
- [ ] Load testing
- [ ] Security audit
- [ ] User acceptance testing (all modules)
- [ ] Fix all issues
- [ ] Generate migration report
- [ ] Archive legacy database (read-only)

**Phase 9: Go-Live (Day 52+)**

- [ ] Final backup
- [ ] Deploy to production
- [ ] Switch DNS/URL
- [ ] Monitor error logs (24/7)
- [ ] Monitor performance
- [ ] User support & training
- [ ] Bug fixes
- [ ] Keep legacy DB backup (3-6 bulan)
- [ ] Post-migration review meeting

### Timeline Summary

```
┌─────────────────────────────────────────────────────────────┐
│                    MIGRATION TIMELINE                       │
├─────────────────────────────────────────────────────────────┤
│ Week -2 to -1: Preparation & Analysis         (14 days)    │
│ Week 1:        Phase 0-1 (Setup & Users)      (5 days)     │
│ Week 2:        Phase 2 (Master Data)          (5 days)     │
│ Week 3-4:      Phase 3-4 (IKU & Akreditasi)   (10 days)    │
│ Week 5-6:      Phase 5-6 (Audit & Dokumen)    (10 days)    │
│ Week 7:        Phase 7 (Optional)             (5 days)     │
│ Week 8:        Phase 8 (Validation)           (5 days)     │
│ Week 9+:       Phase 9 (Go-Live & Monitor)    (Ongoing)    │
├─────────────────────────────────────────────────────────────┤
│ TOTAL ESTIMATED TIME: 8-10 WEEKS                           │
└─────────────────────────────────────────────────────────────┘
```

### Success Criteria

**Migration dianggap sukses jika:**

✅ **Data Integrity**

- 100% data termigrasi tanpa loss
- Record counts match (old vs new)
- Foreign key relationships intact
- No orphaned records

✅ **Functionality**

- Semua features berfungsi normal
- Login dengan credentials lama works
- Dropdown master data populated
- File downloads working
- Calculations correct

✅ **Performance**

- Response time acceptable (<2s)
- No memory issues
- No timeout errors
- Database queries optimized

✅ **User Acceptance**

- Users dapat login
- Users dapat akses data historis
- Users dapat create new data
- No major complaints
- Training completed

✅ **Documentation**

- Migration report generated
- Issues documented
- Lessons learned documented
- Rollback plan ready

---

## 📞 SUPPORT & CONTACTS

### Migration Team

| Role              | Name | Contact | Responsibility          |
| ----------------- | ---- | ------- | ----------------------- |
| Project Manager   | -    | -       | Overall coordination    |
| Database Admin    | -    | -       | Database setup & backup |
| Backend Developer | -    | -       | Migration code          |
| QA Tester         | -    | -       | Testing & validation    |
| User Support      | -    | -       | User training & support |

### Escalation Path

1. **Level 1:** Developer team (fix code issues)
2. **Level 2:** Database admin (fix data issues)
3. **Level 3:** Project manager (decision making)
4. **Level 4:** Stakeholders (major issues)

### Emergency Contacts

- **Database Issues:** [DBA Contact]
- **Server Issues:** [DevOps Contact]
- **Application Issues:** [Dev Lead Contact]
- **Business Issues:** [PM Contact]

---

## 📚 REFERENCES

### Documentation

- Laravel Database: https://laravel.com/docs/database
- Laravel Migrations: https://laravel.com/docs/migrations
- PostgreSQL: https://www.postgresql.org/docs/

### Tools

- Laravel Debugbar: https://github.com/barryvdh/laravel-debugbar
- Laravel Telescope: https://laravel.com/docs/telescope
- DB Browser: https://dbeaver.io/

### Best Practices

- Strangler Fig Pattern: https://martinfowler.com/bliki/StranglerFigApplication.html
- Database Migration Patterns: https://www.martinfowler.com/articles/evodb.html

---

## 📝 NOTES & LESSONS LEARNED

**Catatan penting selama migrasi:**

```
[Date] [Module] [Issue/Learning]
- 2025-12-01 | Users | Email harus lowercase untuk login
- 2025-12-02 | Prodi | Parent unit_kerja harus dimigrasi dulu
- ...
```

**Tips & Tricks:**

1. **Selalu dry run dulu** sebelum migrasi real
2. **Backup sebelum setiap phase** untuk safety
3. **Migrasi batch kecil** (100-500 records) untuk monitoring
4. **Monitor memory usage** untuk data besar
5. **Test setiap phase** sebelum lanjut ke phase berikutnya
6. **Dokumentasi issues** untuk reference
7. **Keep legacy DB** minimal 3-6 bulan sebagai backup

---

## ✨ CONCLUSION

Migrasi database adalah proses yang kompleks tapi bisa dilakukan dengan aman menggunakan pendekatan bertahap. Kunci suksesnya adalah:

1. **Persiapan matang** - Analisis dan planning
2. **Testing menyeluruh** - Dry run dan validation
3. **Monitoring ketat** - Track progress dan issues
4. **Backup strategy** - Always have rollback plan
5. **User communication** - Keep users informed

Dengan mengikuti panduan ini, migrasi dari aplikasi legacy ke SIM-PM baru dapat dilakukan dengan **zero downtime** dan **minimal disruption** untuk users.

**Good luck with your migration! 🚀**

---

**Document Version:** 1.0  
**Last Updated:** 2025-12-01  
**Status:** Ready for Implementation  
**Next Review:** After Phase 1 completion
