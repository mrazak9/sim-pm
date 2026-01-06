# Implementation Plan: Pivot Table dan Sync Data SIAKAD

## Overview

Task list ini mengimplementasikan dua fitur utama:

1. **Pivot Table System** - Relasi many-to-many periode-butir tanpa duplikasi
2. **SIAKAD Data Sync** - Sync data otomatis dari database eksternal ke lokal

**Prinsip Implementasi:**

- Database eksternal (SIAKAD) hanya dibaca (read-only)
- Database lokal (sim_pm) yang dimodifikasi
- Implementasi bertahap dengan testing di setiap fase
- Setiap task build on previous tasks

---

## Phase 1: Database Structure & Models

### Task 1: Create Pivot Table Migration

- [x] 1.1 Create migration for `periode_butirs` table

  - ✅ Created migration file: `2025_12_16_075919_create_periode_butirs_table.php`
  - ✅ Added columns: id, periode_akreditasi_id, butir_akreditasi_id, urutan, is_active, timestamps
  - ✅ Added foreign keys with CASCADE delete
  - ✅ Added unique constraint on (periode_akreditasi_id, butir_akreditasi_id)
  - ✅ Added indexes for performance
  - ✅ Migration ran successfully
  - _Requirements: 1.1, 1.2, 1.3_

- [x] 1.2 Create migration for `data_sync_logs` table

  - ✅ Created migration file: `2025_12_16_080340_create_data_sync_logs_table.php`
  - ✅ Added columns: id, pengisian_butir_id, data_source_type, sync_at, synced_by, records_fetched, records_inserted, records_updated, records_unchanged, status, error_message, metadata (JSONB), created_at
  - ✅ Added foreign keys to pengisian_butirs and users with CASCADE delete
  - ✅ Added indexes on pengisian_butir_id, data_source_type, status, sync_at
  - ✅ Added composite index on (pengisian_butir_id, sync_at)
  - ✅ Migration ran successfully
  - _Requirements: 8.1, 8.2, 8.3_

- [x] 1.3 Create migration to modify `butir_akreditasis` table

  - ✅ Created migration file: `2025_12_16_080629_add_instrumen_id_and_remove_old_columns_from_butir_akreditasis.php`
  - ✅ Added column `instrumen_id` (bigint, nullable initially)
  - ✅ Added foreign key to instrumen_akreditasis with CASCADE delete
  - ✅ Populated instrumen_id from existing data (mapped from instrumen string)
  - ✅ Removed `periode_akreditasi_id` column (moved to pivot table)
  - ✅ Removed `template_id` column (no longer needed)
  - ✅ Migration ran successfully
  - _Requirements: 1.4_

- [x] 1.4 Run migrations and verify schema
  - ✅ Ran all migrations successfully
  - ✅ Verified `periode_butirs` table created with 7 columns, unique constraint, 2 foreign keys
  - ✅ Verified `data_sync_logs` table created with 13 columns, 2 foreign keys, 6 indexes
  - ✅ Verified `butir_akreditasis` modified: instrumen_id added, old columns removed
  - ✅ Verified all constraints and indexes created correctly
  - ✅ Cascade delete behavior configured
  - _Requirements: 1.5_

### Task 2: Create and Update Models

- [x] 2.1 Create PeriodeButir model

  - ✅ Created file: `app/Models/PeriodeButir.php`
  - ✅ Defined table name, fillable, casts
  - ✅ Added relationship: belongsTo PeriodeAkreditasi
  - ✅ Added relationship: belongsTo ButirAkreditasi
  - _Requirements: 1.1_

- [x] 2.2 Update ButirAkreditasi model

  - ✅ Added `instrumen_id` to fillable
  - ✅ Added relationship: belongsTo InstrumenAkreditasi (instrumenAkreditasi)
  - ✅ Added relationship: belongsToMany PeriodeAkreditasi via periode_butirs (periodes)
  - ✅ Added accessor: getDataSourceAttribute()
  - ✅ Added method: hasDataSource()
  - ✅ Removed old periode_akreditasi_id and template_id from fillable
  - ✅ Updated scopes to use instrumen_id
  - _Requirements: 1.4, 5.1_

- [x] 2.3 Update PeriodeAkreditasi model

  - ✅ Added relationship: belongsToMany ButirAkreditasi via periode_butirs (butirs)
  - ✅ Added method: activeButirs() - filter by is_active
  - ✅ Added withPivot: urutan, is_active
  - ✅ Added orderByPivot: urutan
  - ✅ Updated getProgressPersentaseAttribute to use activeButirs
  - ✅ Kept legacy butirAkreditasis() for backward compatibility
  - _Requirements: 1.1, 4.1_

- [x] 2.4 Create DataSyncLog model
  - ✅ Created file: `app/Models/DataSyncLog.php`
  - ✅ Defined table name, fillable, casts
  - ✅ Added relationship: belongsTo PengisianButir
  - ✅ Added relationship: belongsTo User (syncedBy)
  - ✅ Cast sync_at to datetime, metadata to array
  - ✅ Disabled automatic timestamps (using created_at only)
  - _Requirements: 8.1, 8.2_

---

## Phase 2: Backend Services - Pivot Table Operations

### Task 3: Implement PeriodeAkreditasiService

- [x] 3.1 Create PeriodeAkreditasiService

  - ✅ Service already exists: `app/Services/PeriodeAkreditasiService.php`
  - ✅ Constructor with dependency injection already implemented
  - _Requirements: 2.1_

- [x] 3.2 Implement importButir method

  - ✅ Accepts periodeId and array of butirIds
  - ✅ Gets existing butir IDs to prevent duplicates
  - ✅ Filters out already imported butir
  - ✅ Gets max urutan in periode
  - ✅ Prepares pivot data with urutan and is_active
  - ✅ Attaches butir to periode using attach()
  - ✅ Returns statistics (imported, skipped, message)
  - ✅ Added logging for tracking
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_

- [x] 3.3 Implement reorderButir method

  - ✅ Accepts periodeId and array of new order
  - ✅ Uses database transaction
  - ✅ Loops through new order and updateExistingPivot
  - ✅ Updates urutan and updated_at
  - ✅ Commits transaction with error handling
  - ✅ Added logging for tracking
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5_

- [x] 3.4 Implement toggleButirActive method

  - ✅ Accepts periodeId and butirId
  - ✅ Gets pivot record
  - ✅ Toggles is_active value
  - ✅ Updates pivot using updateExistingPivot
  - ✅ Returns new status
  - ✅ Added validation and logging
  - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_

- [x] 3.5 Implement removeButir method
  - ✅ Accepts periodeId and butirId
  - ✅ Detaches butir from periode
  - ✅ Returns success status
  - ✅ Added logging for tracking
  - _Requirements: 1.5_

---

## Phase 3: Backend Services - Data Sync

### Task 4: Implement ButirDataProviderService

- [x] 4.1 Create ButirDataProviderService

  - ✅ Created file: `app/Services/ButirDataProviderService.php`
  - ✅ Added getData method with match expression for types
  - ✅ Added error handling and logging
  - _Requirements: 9.1, 9.10_

- [x] 4.2 Implement getDosenAktif method

  - ✅ Uses DB::connection('siakad') for read-only access
  - ✅ Queries sdm.ms_pegawai with joins to lv_jenjangpendidikan, ms_fungsional, ms_unit
  - ✅ Filters by idtipepeg IN ('D', 'AD') and idstatusaktif = 'AA'
  - ✅ Selects relevant fields (nip, namalengkap, nidn, pendidikan, jabatan_fungsional, unit_kerja, bidang_keahlian, email)
  - ✅ Applies prodi_kode filter if provided
  - ✅ Returns Collection (SELECT only, no write operations)
  - _Requirements: 9.1, 6.3, 6.4_

- [x] 4.3 Implement getDosenPerProdi method

  - ✅ Similar to getDosenAktif with prodi filter
  - ✅ Joins with sdm.ms_unit for prodi filtering
  - ✅ Includes kode_prodi in result
  - ✅ Filters by prodi_kode
  - _Requirements: 9.2_

- [x] 4.4 Implement getMahasiswaAktif method

  - ✅ Queries akademik.ms_mahasiswa with join to ms_unit
  - ✅ Filters by status aktif (idstatusaktif = 'A')
  - ✅ Applies prodi_kode and angkatan filters
  - ✅ Returns Collection (SELECT only)
  - _Requirements: 9.3_

- [x] 4.5 Implement getMahasiswaBaru method

  - ✅ Queries from mutu database (mutu.mahasiswa_baru)
  - ✅ Joins with mutu.program_studi
  - ✅ Filters by prodi_kode and tahun_masuk
  - ✅ Returns Collection (SELECT only)
  - _Requirements: 9.4_

- [x] 4.6 Implement getMahasiswaLulus method

  - ✅ Queries lulusan data from akademik.ms_mahasiswa
  - ✅ Filters by status lulus (idstatusaktif = 'L')
  - ✅ Filters by prodi_kode and tahun_lulus
  - ✅ Includes tanggal_lulus, ipk, lama_studi
  - _Requirements: 9.5_

- [x] 4.7 Implement getPenelitian method

  - ✅ Queries gate.penelitian with join to sdm.ms_pegawai
  - ✅ Filters by tahun and status
  - ✅ Returns Collection (SELECT only)
  - _Requirements: 9.6_

- [x] 4.8 Implement getPublikasi method

  - ✅ Queries gate.publikasi with join to sdm.ms_pegawai
  - ✅ Filters by tahun and jenis_publikasi
  - ✅ Returns Collection (SELECT only)
  - _Requirements: 9.7_

- [x] 4.9 Implement getPengabdian method

  - ✅ Queries gate.pengabdian with join to sdm.ms_pegawai
  - ✅ Filters by tahun and status
  - ✅ Returns Collection (SELECT only)
  - _Requirements: 9.8_

- [x] 4.10 Implement getKerjasama method
  - ✅ Queries gate.kerjasama
  - ✅ Filters by tahun, jenis_kerjasama, tingkat, and status
  - ✅ Returns Collection (SELECT only)
  - _Requirements: 9.9_

### Task 5: Implement ButirDataSyncService

- [x] 5.1 Create ButirDataSyncService

  - ✅ Created file: `app/Services/ButirDataSyncService.php`
  - ✅ Injected ButirDataProviderService in constructor
  - _Requirements: 6.1_

- [x] 5.2 Implement sync method

  - ✅ Loads PengisianButir with butirAkreditasi.columnMappings and periodeAkreditasi.programStudi
  - ✅ Gets data source config from metadata
  - ✅ Validates data source is enabled
  - ✅ Gets column mappings (field_name → column_name)
  - ✅ Gets field mapping from data source config
  - ✅ Builds filters from periode context
  - ✅ Fetches data from external DB (read-only via ButirDataProviderService)
  - ✅ Calls transformAndSync
  - ✅ Logs sync to local DB (success or failure)
  - ✅ Returns statistics
  - ✅ Added comprehensive error handling and logging
  - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5, 6.10_

- [x] 5.3 Implement transformAndSync method

  - ✅ Uses LOCAL database transaction (DB::beginTransaction)
  - ✅ If mode is 'replace', deletes existing data from LOCAL DB
  - ✅ Gets max row_number from LOCAL DB
  - ✅ Loops through external data
  - ✅ Transforms: SIAKAD field → Form field → Column c1-c30
  - ✅ Checks if exists in LOCAL DB (for merge mode)
  - ✅ If exists and changed, updates LOCAL DB
  - ✅ If not exists, inserts to LOCAL DB
  - ✅ Commits LOCAL DB transaction
  - ✅ On error, rollbacks LOCAL DB only
  - ✅ Returns statistics (inserted, updated, unchanged, total_fetched)
  - ✅ Added detailed logging for tracking
  - _Requirements: 6.5, 6.6, 6.7, 6.8, 6.9, 6.10, 7.1, 7.2, 7.3, 7.4, 7.5_

- [x] 5.4 Implement buildFilters method

  - ✅ Gets filters from data source config
  - ✅ Auto-injects prodi_kode if by_prodi is enabled
  - ✅ Gets prodi from periode → programStudi
  - ✅ Returns merged filters
  - ✅ Copies other config filters
  - ✅ Added logging for filter tracking
  - _Requirements: 6.2_

- [x] 5.5 Implement logSync method
  - ✅ Creates DataSyncLog record in LOCAL DB
  - ✅ Saves pengisian_butir_id, data_source_type, sync_at, synced_by
  - ✅ Saves statistics (records_fetched, inserted, updated, unchanged)
  - ✅ Saves status ('success' or 'failed')
  - ✅ Saves error_message if failed
  - ✅ Added error handling to prevent logging failures from breaking sync
  - _Requirements: 8.1, 8.2, 8.3, 8.4_

---

## Phase 4: API Controllers

### Task 6: Implement PeriodeAkreditasiController endpoints

- [x] 6.1 Add getButirs method

  - ✅ GET /api/periode-akreditasi/{id}/butirs
  - ✅ Loads periode with butirs relationship
  - ✅ Includes pivot data (urutan, is_active, timestamps)
  - ✅ Returns JSON response with butir details
  - ✅ Added error handling
  - _Requirements: 2.1_

- [x] 6.2 Add importButir method

  - ✅ POST /api/periode-akreditasi/{id}/butirs
  - ✅ Validates request: butir_ids (required, array, exists in butir_akreditasis)
  - ✅ Calls PeriodeAkreditasiService::importButir
  - ✅ Returns statistics (imported, skipped, message)
  - ✅ Added error handling
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_

- [x] 6.3 Add reorderButir method

  - ✅ PUT /api/periode-akreditasi/{id}/butirs/reorder
  - ✅ Validates request: order (required, array with butir_id and urutan)
  - ✅ Calls PeriodeAkreditasiService::reorderButir
  - ✅ Returns success response
  - ✅ Added error handling
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5_

- [x] 6.4 Add toggleButirActive method

  - ✅ PATCH /api/periode-akreditasi/{id}/butirs/{butirId}/toggle
  - ✅ Calls PeriodeAkreditasiService::toggleButirActive
  - ✅ Returns new status (is_active)
  - ✅ Added error handling
  - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_

- [x] 6.5 Add removeButir method
  - ✅ DELETE /api/periode-akreditasi/{id}/butirs/{butirId}
  - ✅ Calls PeriodeAkreditasiService::removeButir
  - ✅ Returns success response
  - ✅ Added error handling
  - _Requirements: 1.5_

### Task 7: Create DataSyncController

- [x] 7.1 Create DataSyncController

  - ✅ Created file: `app/Http/Controllers/Api/DataSyncController.php`
  - ✅ Injected ButirDataSyncService and ButirDataProviderService in constructor
  - _Requirements: 6.1_

- [x] 7.2 Implement syncData method

  - ✅ POST /api/pengisian-butir/{id}/sync-data
  - ✅ Validates user is PIC of this butir (or admin/super-admin)
  - ✅ Validates periode is not expired (checks deadline_pengumpulan)
  - ✅ Validates pengisian is not approved
  - ✅ Validates butir has data source enabled
  - ✅ Calls ButirDataSyncService::sync
  - ✅ Handles exceptions and returns appropriate errors with HTTP status codes
  - ✅ Returns sync statistics (total_fetched, inserted, updated, unchanged, sync_at)
  - ✅ Added comprehensive validation and error handling
  - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5, 6.6, 6.7, 6.8, 6.9, 6.10, 11.1, 11.2, 11.3_

- [x] 7.3 Implement getSyncLogs method

  - ✅ GET /api/pengisian-butir/{id}/sync-logs
  - ✅ Loads DataSyncLog with syncedBy relationship
  - ✅ Filters by pengisian_butir_id
  - ✅ Orders by sync_at desc
  - ✅ Limits to 10 recent logs
  - ✅ Returns JSON response with formatted data
  - ✅ Includes synced_by user details
  - _Requirements: 8.5_

- [x] 7.4 Implement previewSync method

  - ✅ GET /api/pengisian-butir/{id}/preview-sync
  - ✅ Gets data source config from butir metadata
  - ✅ Builds filters (auto-injects prodi_kode)
  - ✅ Fetches preview data (limit 10)
  - ✅ Transforms data using field mapping
  - ✅ Returns preview without saving to database
  - ✅ Shows total available records and applied filters
  - _Requirements: 6.2, 6.3, 6.4_

### Task 8: Create DataSourceController

- [x] 8.1 Create DataSourceController

  - ✅ Created file: `app/Http/Controllers/Api/DataSourceController.php`
  - _Requirements: 5.1, 5.2_

- [x] 8.2 Implement index method

  - ✅ GET /api/data-sources
  - ✅ Returns available data source types (9 types)
  - ✅ Includes type, name, description, connection, schema
  - ✅ Indicates which sources require prodi filter
  - _Requirements: 5.2, 9.1-9.9_

- [x] 8.3 Implement getFields method
  - ✅ GET /api/data-sources/{type}/fields
  - ✅ Returns available fields for the type
  - ✅ Includes name, label, type for each field
  - ✅ Uses match expression for different types
  - ✅ Returns 404 for unknown types
  - _Requirements: 5.3_

### Task 9: Add API Routes

- [x] 9.1 Add routes to routes/api.php
  - ✅ Added periode-butir management routes:
    - GET /api/periode-akreditasi/{id}/butirs
    - POST /api/periode-akreditasi/{id}/butirs
    - PUT /api/periode-akreditasi/{id}/butirs/reorder
    - PATCH /api/periode-akreditasi/{id}/butirs/{butirId}/toggle
    - DELETE /api/periode-akreditasi/{id}/butirs/{butirId}
  - ✅ Added data sync routes:
    - POST /api/pengisian-butir/{id}/sync-data
    - GET /api/pengisian-butir/{id}/sync-logs
    - GET /api/pengisian-butir/{id}/preview-sync
  - ✅ Added data source routes:
    - GET /api/data-sources
    - GET /api/data-sources/{type}/fields
  - ✅ Added use statements for DataSyncController and DataSourceController
  - ✅ Routes inherit auth middleware from parent group
  - _Requirements: All API requirements_

---

## Phase 5: Frontend Components

### Task 10: Create ImportButirModal Component

- [x] 10.1 Create ImportButirModal.vue

  - ✅ Updated existing file: `resources/js/components/akreditasi/ImportButirModal.vue`
  - ✅ Setup props: periodeId, instrumenId, isOpen
  - ✅ Setup emits: update:show, imported
  - _Requirements: 2.1_

- [x] 10.2 Implement butir list with checkbox

  - ✅ Fetches butir list from API (/api/butir-akreditasi)
  - ✅ Displays in scrollable list (max-h-96)
  - ✅ Added checkbox for multi-select with toggle functionality
  - ✅ Shows kode, nama, kategori, deskripsi
  - ✅ Added "Select All" checkbox for filtered results
  - _Requirements: 2.1, 2.2_

- [x] 10.3 Add search and filter

  - ✅ Added search input for kode/nama with real-time filtering
  - ✅ Added kategori filter dropdown
  - ✅ Implemented computed filteredButirs
  - ✅ Shows selected count and total count
  - _Requirements: 2.1_

- [x] 10.4 Implement import action
  - ✅ Collects selected butir IDs
  - ✅ Calls POST /api/periode-akreditasi/{id}/butirs with butir_ids
  - ✅ Shows loading state with spinner
  - ✅ Handles success/error with messages
  - ✅ Emits imported event with result
  - ✅ Closes modal on success after 1.5s delay
  - _Requirements: 2.3, 2.4, 2.5_

### Task 11: Create SyncDataButton Component

- [x] 11.1 Create SyncDataButton.vue

  - ✅ Created file: `resources/js/components/akreditasi/SyncDataButton.vue`
  - ✅ Setup props: pengisianButirId, dataSource, lastSync
  - ✅ Setup emits: synced
  - _Requirements: 6.1, 12.1_

- [x] 11.2 Implement sync button UI

  - ✅ Show data source description from props
  - ✅ Show last sync time with relative formatting (e.g., "2 jam yang lalu")
  - ✅ Add sync button with loading state and spinner
  - ✅ Add history button (clock icon) to toggle sync logs panel
  - ✅ Responsive design with dark mode support
  - _Requirements: 12.1, 12.2, 12.3_

- [x] 11.3 Implement syncData method

  - ✅ Call POST /api/pengisian-butir/{id}/sync-data
  - ✅ Show loading indicator with spinner during sync
  - ✅ Handle success: display result summary with statistics
  - ✅ Handle error: show error message with dismiss button
  - ✅ Emit synced event with result data
  - ✅ Auto-hide result after 5 seconds
  - ✅ Added comprehensive error handling
  - _Requirements: 6.8, 12.4, 12.5_

- [x] 11.4 Display sync result
  - ✅ Show inserted count with green badge (+)
  - ✅ Show updated count with blue badge (↻)
  - ✅ Show unchanged count with gray badge (=)
  - ✅ Display in collapsible success panel with dismiss button
  - ✅ Added sync history panel with:
    - Fetches logs from GET /api/pengisian-butir/{id}/sync-logs
    - Shows last 10 sync operations
    - Displays sync_at, status, statistics, and synced_by user
    - Collapsible panel with loading state
  - _Requirements: 12.4, 8.5_

### Task 12: Create DataSourceConfigTab Component

- [x] 12.1 Create DataSourceConfigTab.vue

  - ✅ Created file: `resources/js/components/akreditasi/DataSourceConfigTab.vue`
  - ✅ Setup props: butirId, formConfig, initialConfig
  - ✅ Setup emits: saved
  - ✅ Designed for Template Builder integration
  - _Requirements: 5.1_

- [x] 12.2 Implement enable/disable toggle

  - ✅ Added toggle switch for enabled/disabled
  - ✅ Show/hide config panel when enabled
  - ✅ Reset config when disabled
  - ✅ Visual feedback with toggle animation
  - _Requirements: 5.1_

- [x] 12.3 Implement data source type selector

  - ✅ Fetch available types from GET /api/data-sources
  - ✅ Display in dropdown with descriptions
  - ✅ On change, load available fields from GET /api/data-sources/{type}/fields
  - ✅ Auto-set connection and filters from selected type
  - ✅ Description input for custom label
  - _Requirements: 5.2, 5.3_

- [x] 12.4 Implement field mapping table

  - ✅ Display form fields from formConfig.columns prop
  - ✅ For each field, show dropdown of SIAKAD fields
  - ✅ Show mapping status badges (Mapped/Manual)
  - ✅ Update config.field_mapping on change
  - ✅ Responsive table with dark mode support
  - ✅ Show message when no form fields available
  - _Requirements: 5.4, 7.1, 7.2_

- [x] 12.5 Implement sync options

  - ✅ Radio buttons for mode (merge/replace)
  - ✅ Dropdown for identifier field (shown only in merge mode)
  - ✅ Checkboxes for allow_manual_add, allow_edit, allow_delete
  - ✅ Helper text for each option
  - _Requirements: 5.5_

- [x] 12.6 Implement save configuration
  - ✅ Validate configuration (type, description, identifier for merge mode)
  - ✅ Save to butir metadata via PUT /api/butir-akreditasi/{id}
  - ✅ Show success/error messages with dismiss buttons
  - ✅ Emit saved event with config data
  - ✅ Auto-hide success message after 3 seconds
  - ✅ Disable save button when invalid or saving
  - _Requirements: 5.5_

### Task 13: Update PeriodeAkreditasiDetail Component

- [x] 13.1 Update butir list display

  - ✅ Added new section "Daftar Butir Akreditasi" in PeriodeAkreditasiDetail
  - ✅ Show butir from pivot table via GET /api/periode-akreditasi/{id}/butirs
  - ✅ Display urutan (order number) from pivot
  - ✅ Display is_active status with colored badges (green for active, gray for inactive)
  - ✅ Add visual indicator: opacity-50 for inactive butir
  - ✅ Show kode, nama, kategori for each butir
  - ✅ Loading state and empty state with call-to-action
  - _Requirements: 4.5_

- [x] 13.2 Add import butir button

  - ✅ Added "Tambah Butir" button in section header
  - ✅ Opens ImportButirModal component
  - ✅ Pass periodeId and instrumenId as props
  - ✅ Handle imported event to refresh butir list
  - ✅ Also added button in empty state
  - _Requirements: 2.1_

- [x] 13.3 Implement drag-drop reorder

  - ✅ Implemented using native HTML5 Drag and Drop API
  - ✅ Added drag handle icon in first column
  - ✅ Made table rows draggable with visual feedback
  - ✅ Drag over effect with proper insertion logic
  - ✅ Call PUT /api/periode-akreditasi/{id}/butirs/reorder on drop
  - ✅ Update local state after successful reorder
  - ✅ Revert to original order on error
  - ✅ Re-initialize sortable when butir list changes
  - ✅ Cursor changes (grab/grabbing) for better UX
  - _Requirements: 3.1, 3.4_

- [x] 13.4 Add toggle active button

  - ✅ Added toggle button in status column (clickable badge)
  - ✅ Added eye/eye-off icon button in action column
  - ✅ Call PATCH /api/periode-akreditasi/{id}/butirs/{butirId}/toggle
  - ✅ Update local state on success
  - ✅ Visual feedback with color changes
  - _Requirements: 4.1, 4.5_

- [x] 13.5 Add remove butir button
  - ✅ Added delete button (trash icon) in action column
  - ✅ Confirm dialog before delete
  - ✅ Call DELETE /api/periode-akreditasi/{id}/butirs/{butirId}
  - ✅ Remove from local state on success
  - ✅ Error handling with alert
  - _Requirements: 1.5_

### Task 14: Update PengisianButirForm Component

- [x] 14.1 Add SyncDataButton component

  - ✅ Imported SyncDataButton component
  - ✅ Added component with pengisianButirId, dataSource, lastSync props
  - ✅ Shows only in edit mode when butir has data source enabled
  - ✅ Added computed properties: hasDataSource, dataSourceConfig, lastSyncTime
  - _Requirements: 6.1, 12.1_

- [x] 14.2 Handle synced event

  - ✅ Created handleDataSynced event handler
  - ✅ Updates last_sync_at in form metadata
  - ✅ Shows success notification with sync statistics
  - ✅ Auto-refresh for ButirDataTableForm component
  - _Requirements: 6.8, 12.4_

- [x] 14.3 Add badge for synced data (optional)
  - ✅ Added 'source' field in metadata when syncing data
  - ✅ Added 'Sync' badge on first column of synced rows
  - ✅ Added light blue background for synced rows
  - ✅ Added sync icon and tooltip
  - _Requirements: 12.6_

---

## Phase 6: Testing & Validation

### Task 15: Write Unit Tests

- [ ] 15.1 Test PeriodeButir model relationships

  - Test belongsTo PeriodeAkreditasi
  - Test belongsTo ButirAkreditasi
  - _Requirements: 1.1_

- [ ] 15.2 Test ButirAkreditasi model relationships

  - Test belongsToMany PeriodeAkreditasi
  - Test pivot data (urutan, is_active)
  - Test hasDataSource method
  - _Requirements: 1.4, 5.1_

- [ ] 15.3 Test PeriodeAkreditasiService

  - Test importButir (success, duplicates)
  - Test reorderButir
  - Test toggleButirActive
  - Test removeButir
  - _Requirements: 2.1-2.5, 3.1-3.5, 4.1-4.5_

- [ ] 15.4 Test ButirDataSyncService
  - Test sync method
  - Test transformAndSync (merge mode)
  - Test transformAndSync (replace mode)
  - Test buildFilters
  - Test logSync
  - _Requirements: 6.1-6.10, 7.1-7.5, 8.1-8.5_

### Task 16: Write Integration Tests

- [ ] 16.1 Test API endpoints - Periode Butir

  - Test GET /api/periode-akreditasi/{id}/butirs
  - Test POST /api/periode-akreditasi/{id}/butirs
  - Test PUT /api/periode-akreditasi/{id}/butirs/reorder
  - Test PATCH /api/periode-akreditasi/{id}/butirs/{butirId}/toggle
  - Test DELETE /api/periode-akreditasi/{id}/butirs/{butirId}
  - _Requirements: All Periode-Butir requirements_

- [ ] 16.2 Test API endpoints - Data Sync

  - Test POST /api/pengisian-butir/{id}/sync-data
  - Test GET /api/pengisian-butir/{id}/sync-logs
  - Test error scenarios (no data source, connection failed, etc.)
  - _Requirements: 6.1-6.10, 8.1-8.5, 10.1-10.6_

- [ ] 16.3 Test database constraints
  - Test unique constraint on pivot table
  - Test cascade delete behavior
  - Test foreign key constraints
  - _Requirements: 1.3, 1.5_

### Task 17: Manual Testing & Bug Fixes

- [ ] 17.1 Test import butir flow end-to-end

  - Create periode
  - Import butir
  - Verify pivot records
  - Test duplicate prevention
  - _Requirements: 2.1-2.5_

- [ ] 17.2 Test sync data flow end-to-end

  - Configure data source in template
  - Open pengisian form
  - Click sync button
  - Verify data synced correctly
  - Check sync logs
  - _Requirements: 6.1-6.10, 8.1-8.5_

- [ ] 17.3 Test reorder and toggle

  - Reorder butir
  - Toggle active/inactive
  - Verify changes persist
  - _Requirements: 3.1-3.5, 4.1-4.5_

- [ ] 17.4 Test error handling
  - Test with invalid data source config
  - Test with connection failure
  - Test with permission denied
  - Verify error messages are clear
  - _Requirements: 10.1-10.6, 11.1-11.5_

---

## Phase 7: Documentation & Deployment

### Task 18: Update Documentation

- [ ] 18.1 Update API documentation

  - Document new endpoints
  - Add request/response examples
  - Document error codes
  - _Requirements: All_

- [ ] 18.2 Create user guide

  - How to import butir
  - How to configure data source
  - How to sync data
  - Troubleshooting common issues
  - _Requirements: All_

- [ ] 18.3 Update developer documentation
  - Explain pivot table architecture
  - Explain field mapping transformation
  - Add code examples
  - _Requirements: All_

### Task 19: Deployment Preparation

- [ ] 19.1 Review and test migrations

  - Test on staging database
  - Verify data migration scripts
  - Test rollback scenarios
  - _Requirements: 1.1-1.4_

- [ ] 19.2 Configure database connections

  - Verify read-only credentials for SIAKAD
  - Test all external database connections
  - Verify connection pooling settings
  - _Requirements: 6.3, 6.4, 9.10_

- [ ] 19.3 Performance testing

  - Test sync with 1000+ records
  - Verify sync completes in < 30 seconds
  - Test concurrent sync operations
  - Monitor database query performance
  - _Requirements: Performance requirements_

- [ ] 19.4 Security review
  - Verify read-only access to external DB
  - Verify permission checks
  - Test SQL injection prevention
  - Review error messages (no sensitive data)
  - _Requirements: Security requirements_

### Task 20: Deployment

- [ ] 20.1 Deploy to staging

  - Run migrations
  - Deploy backend code
  - Deploy frontend code
  - Run smoke tests
  - _Requirements: All_

- [ ] 20.2 User acceptance testing

  - Test with real users
  - Collect feedback
  - Fix critical bugs
  - _Requirements: All_

- [ ] 20.3 Deploy to production

  - Schedule maintenance window
  - Backup database
  - Run migrations
  - Deploy code
  - Verify deployment
  - Monitor for errors
  - _Requirements: All_

- [ ] 20.4 Post-deployment monitoring
  - Monitor sync success rate
  - Monitor API response times
  - Monitor error logs
  - Monitor database performance
  - _Requirements: All_

---

## Summary

**Total Tasks:** 20 main tasks with 100+ sub-tasks

**Estimated Timeline:**

- Phase 1-2: 3-4 days (Database & Backend Core)
- Phase 3-4: 4-5 days (Services & API)
- Phase 5: 4-5 days (Frontend)
- Phase 6: 3-4 days (Testing)
- Phase 7: 2-3 days (Documentation & Deployment)

**Total:** ~16-21 days

**Critical Path:**

1. Database migrations (Phase 1)
2. Models & Services (Phase 2-3)
3. API Controllers (Phase 4)
4. Frontend Components (Phase 5)
5. Testing & Deployment (Phase 6-7)

**Key Success Metrics:**

- ✅ No butir template duplication
- ✅ Sync success rate > 95%
- ✅ Sync time < 30 seconds for 1000 records
- ✅ Zero write operations to external DB
- ✅ All tests passing
