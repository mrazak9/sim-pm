<?php

namespace App\Services;

use App\Models\ButirData;
use App\Models\PengisianButir;
use App\Models\DataSyncLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        try {
            // Load pengisian with relationships
            $pengisian = PengisianButir::with(['butirAkreditasi.columnMappings', 'periodeAkreditasi.programStudi'])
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
            $this->logSync($pengisianButirId, $dataSource['type'], $userId, $result, 'success');

            Log::info('Data sync completed successfully', [
                'pengisian_butir_id' => $pengisianButirId,
                'data_source_type' => $dataSource['type'],
                'result' => $result
            ]);

            return $result;
        } catch (\Exception $e) {
            // Log failed sync
            $this->logSync(
                $pengisianButirId,
                $dataSource['type'] ?? 'unknown',
                $userId,
                ['total_fetched' => 0, 'inserted' => 0, 'updated' => 0, 'unchanged' => 0],
                'failed',
                $e->getMessage()
            );

            Log::error('Data sync failed', [
                'pengisian_butir_id' => $pengisianButirId,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Transform and sync data to LOCAL database only
     *
     * @param int $pengisianButirId
     * @param \Illuminate\Support\Collection $externalData
     * @param array $columnMappings
     * @param array $fieldMapping
     * @param array $syncOptions
     * @return array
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

                if (empty($dataToSave)) {
                    continue;
                }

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
                        // Mark as synced data
                        $metadata = $existing->metadata ?? [];
                        $metadata['source'] = 'sync';
                        $metadata['synced_at'] = now()->toIso8601String();

                        $existing->update([
                            ...$dataToSave,
                            'metadata' => $metadata
                        ]);  // Update LOCAL DB
                        $updated++;
                    } else {
                        $unchanged++;
                    }
                } else {
                    $rowNumber++;
                    ButirData::create([  // Insert to LOCAL DB
                        'pengisian_butir_id' => $pengisianButirId,
                        'row_number' => $rowNumber,
                        ...$dataToSave,
                        'metadata' => [
                            'source' => 'sync',
                            'synced_at' => now()->toIso8601String()
                        ]
                    ]);
                    $inserted++;
                }
            }

            DB::commit();  // Commit LOCAL DB transaction

            Log::info('Transform and sync completed', [
                'pengisian_butir_id' => $pengisianButirId,
                'mode' => $mode,
                'inserted' => $inserted,
                'updated' => $updated,
                'unchanged' => $unchanged
            ]);
        } catch (\Exception $e) {
            DB::rollBack();  // Rollback LOCAL DB only
            Log::error('Transform and sync failed', [
                'pengisian_butir_id' => $pengisianButirId,
                'error' => $e->getMessage()
            ]);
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
     *
     * @param PengisianButir $pengisian
     * @param array $dataSource
     * @return array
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
            if ($periode && $periode->program_studi_id) {
                $prodi = $periode->programStudi;
                if ($prodi) {
                    $result['prodi_kode'] = $prodi->kode_siakad ?? $prodi->kode;
                }
            }
        }

        // Copy other filters from config
        foreach ($configFilters as $key => $value) {
            if ($key !== 'by_prodi' && !isset($result[$key])) {
                $result[$key] = $value;
            }
        }

        Log::info('Built filters for sync', [
            'pengisian_butir_id' => $pengisian->id,
            'filters' => $result
        ]);

        return $result;
    }

    /**
     * Log sync to LOCAL database
     *
     * @param int $pengisianButirId
     * @param string $type
     * @param int $userId
     * @param array $result
     * @param string $status
     * @param string|null $errorMessage
     * @return void
     */
    protected function logSync(
        int $pengisianButirId,
        string $type,
        int $userId,
        array $result,
        string $status = 'success',
        ?string $errorMessage = null
    ): void {
        try {
            // Write to LOCAL DB only
            DataSyncLog::create([
                'pengisian_butir_id' => $pengisianButirId,
                'data_source_type' => $type,
                'sync_at' => now(),
                'synced_by' => $userId,
                'records_fetched' => $result['total_fetched'] ?? 0,
                'records_inserted' => $result['inserted'] ?? 0,
                'records_updated' => $result['updated'] ?? 0,
                'records_unchanged' => $result['unchanged'] ?? 0,
                'status' => $status,
                'error_message' => $errorMessage,
                'created_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log sync', [
                'pengisian_butir_id' => $pengisianButirId,
                'error' => $e->getMessage()
            ]);
            // Don't throw - logging failure shouldn't break the sync
        }
    }
}
