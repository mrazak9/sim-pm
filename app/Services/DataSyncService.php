<?php

namespace App\Services;

use App\Models\ButirAkreditasi;
use App\Models\PengisianButir;
use App\Models\ButirData;
use App\Models\DataSourceMapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DataSyncService
{
    /**
     * Get table mapping from database or fallback to hardcoded
     */
    protected function getTableMapping(string $type, string $connection): ?array
    {
        // Try to get custom mapping from database
        $mapping = DataSourceMapping::getMapping($type, $connection);

        if ($mapping) {
            return [
                'table' => $mapping->table_name,
                'columns' => $mapping->column_mappings,
                'default_filters' => $mapping->default_filters ?? [],
            ];
        }

        // Fallback to hardcoded mapping (for backward compatibility)
        return $this->getHardcodedMapping($type);
    }

    /**
     * Get hardcoded mapping as fallback
     */
    protected function getHardcodedMapping(string $type): ?array
    {
        $mappings = [
            'mahasiswa' => [
                'table' => 'mahasiswa',
                'columns' => ['nim', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'prodi_id', 'status', 'tahun_masuk'],
                'default_filters' => [],
            ],
            'dosen' => [
                'table' => 'dosen',
                'columns' => ['nidn', 'nama', 'jenis_kelamin', 'pendidikan_terakhir', 'jabatan_akademik', 'status_kepegawaian', 'prodi_id'],
                'default_filters' => [],
            ],
            'penelitian' => [
                'table' => 'penelitian',
                'columns' => ['judul', 'ketua', 'tahun', 'sumber_dana', 'jumlah_dana', 'status'],
                'default_filters' => [],
            ],
            'pengabdian' => [
                'table' => 'pengabdian',
                'columns' => ['judul', 'ketua', 'tahun', 'lokasi', 'mitra', 'status'],
                'default_filters' => [],
            ],
            'publikasi' => [
                'table' => 'publikasi',
                'columns' => ['judul', 'penulis', 'tahun', 'jurnal', 'jenis'],
                'default_filters' => [],
            ],
            'lulusan' => [
                'table' => 'lulusan',
                'columns' => ['nim', 'nama', 'prodi_id', 'tahun_lulus', 'ipk', 'lama_studi'],
                'default_filters' => [],
            ],
        ];

        return $mappings[$type] ?? null;
    }

    /**
     * Preview data from external database before sync
     */
    public function previewData(ButirAkreditasi $butir, array $additionalFilters = []): array
    {
        try {
            // Check if data source is enabled
            if (!$butir->hasDataSource()) {
                throw new \Exception('Data source tidak aktif untuk butir ini');
            }

            $dataSource = $butir->data_source;
            $connection = $dataSource['connection'] ?? 'siakad';
            $type = $dataSource['type'] ?? 'custom';

            // Build query based on type
            $query = $this->buildQuery($type, $dataSource, $additionalFilters);

            // Execute query on external database (read-only)
            $results = DB::connection($connection)->select($query['sql'], $query['bindings']);

            return [
                'success' => true,
                'count' => count($results),
                'data' => array_slice($results, 0, 10), // Preview first 10 rows
                'total' => count($results),
                'query' => $query['sql'],
            ];
        } catch (\Exception $e) {
            Log::error('Failed to preview data', [
                'butir_id' => $butir->id,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Sync data from external database to local database
     */
    public function syncData(PengisianButir $pengisianButir, array $additionalFilters = []): array
    {
        try {
            $butir = $pengisianButir->butirAkreditasi;

            // Check if data source is enabled
            if (!$butir->hasDataSource()) {
                throw new \Exception('Data source tidak aktif untuk butir ini');
            }

            $dataSource = $butir->data_source;
            $connection = $dataSource['connection'] ?? 'siakad';
            $type = $dataSource['type'] ?? 'custom';

            // Build query
            $query = $this->buildQuery($type, $dataSource, $additionalFilters);

            // Execute query on external database (read-only)
            $results = DB::connection($connection)->select($query['sql'], $query['bindings']);

            if (empty($results)) {
                return [
                    'success' => true,
                    'message' => 'Tidak ada data yang ditemukan',
                    'synced_count' => 0,
                ];
            }

            // Start transaction for local database
            DB::beginTransaction();

            try {
                // Delete existing data if not allowed to keep
                if (!($dataSource['allow_edit'] ?? true)) {
                    ButirData::where('pengisian_butir_id', $pengisianButir->id)->delete();
                }

                $syncedCount = 0;
                $columns = $this->getColumnsForType($type);

                foreach ($results as $row) {
                    $rowData = (array) $row;

                    // Map data to c1-c30 columns
                    $butirData = [
                        'pengisian_butir_id' => $pengisianButir->id,
                    ];

                    foreach ($columns as $index => $column) {
                        $columnName = 'c' . ($index + 1);
                        $butirData[$columnName] = $rowData[$column] ?? null;
                    }

                    // Create or update butir data
                    ButirData::create($butirData);
                    $syncedCount++;
                }

                // Update pengisian butir metadata
                $metadata = $pengisianButir->metadata ?? [];
                $metadata['last_sync'] = now()->toIso8601String();
                $metadata['last_sync_count'] = $syncedCount;
                $pengisianButir->update(['metadata' => $metadata]);

                DB::commit();

                Log::info('Data synced successfully', [
                    'pengisian_butir_id' => $pengisianButir->id,
                    'synced_count' => $syncedCount,
                ]);

                return [
                    'success' => true,
                    'message' => "Berhasil sync {$syncedCount} data",
                    'synced_count' => $syncedCount,
                ];
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Failed to sync data', [
                'pengisian_butir_id' => $pengisianButir->id ?? null,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Build SQL query based on data source type
     */
    protected function buildQuery(string $type, array $dataSource, array $additionalFilters = []): array
    {
        $filters = array_merge($dataSource['filters'] ?? [], $additionalFilters);

        // Check if using mapping_id (new flow)
        if (isset($dataSource['mapping_id']) && $dataSource['mapping_id']) {
            $mapping = DataSourceMapping::find($dataSource['mapping_id']);

            if (!$mapping) {
                throw new \Exception("Mapping dengan ID {$dataSource['mapping_id']} tidak ditemukan");
            }

            if (!$mapping->is_active) {
                throw new \Exception("Mapping '{$mapping->name}' tidak aktif");
            }

            // Build query from mapping
            return $this->buildQueryFromMapping([
                'table' => $mapping->table_name,
                'columns' => $mapping->column_mappings,
                'default_filters' => $mapping->default_filters ?? [],
            ], $filters);
        }

        // Fallback to old flow (manual configuration)
        $connection = $dataSource['connection'] ?? 'siakad';

        // Handle custom query
        if ($type === 'custom') {
            return $this->buildCustomQuery($dataSource, $filters);
        }

        // Get mapping from database or fallback
        $mapping = $this->getTableMapping($type, $connection);

        if (!$mapping) {
            throw new \Exception("Mapping tidak ditemukan untuk tipe: {$type}");
        }

        // Build query using mapping
        return $this->buildQueryFromMapping($mapping, $filters);
    }

    /**
     * Build query from mapping configuration
     */
    protected function buildQueryFromMapping(array $mapping, array $filters): array
    {
        $table = $mapping['table'];
        $columns = $mapping['columns'];

        // Build SELECT clause
        if (is_array($columns) && !empty($columns)) {
            // If columns is associative array (local => external mapping)
            if (array_keys($columns) !== range(0, count($columns) - 1)) {
                $selectColumns = array_values($columns); // Get external column names
            } else {
                $selectColumns = $columns;
            }
            $selectClause = implode(', ', $selectColumns);
        } else {
            $selectClause = '*';
        }

        $sql = "SELECT {$selectClause} FROM {$table} WHERE 1=1";
        $bindings = [];

        // Add default filters from mapping
        foreach ($mapping['default_filters'] ?? [] as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        // Add user-defined filters
        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Build query for mahasiswa data
     */
    protected function buildMahasiswaQuery(array $filters): array
    {
        $sql = "SELECT 
            nim,
            nama,
            jenis_kelamin,
            tempat_lahir,
            tanggal_lahir,
            prodi_id,
            status,
            tahun_masuk
        FROM mahasiswa
        WHERE 1=1";

        $bindings = [];

        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        $sql .= " ORDER BY nim";

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Build query for dosen data
     */
    protected function buildDosenQuery(array $filters): array
    {
        $sql = "SELECT 
            nidn,
            nama,
            jenis_kelamin,
            pendidikan_terakhir,
            jabatan_akademik,
            status_kepegawaian,
            prodi_id
        FROM dosen
        WHERE 1=1";

        $bindings = [];

        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        $sql .= " ORDER BY nidn";

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Build query for penelitian data
     */
    protected function buildPenelitianQuery(array $filters): array
    {
        $sql = "SELECT 
            judul,
            ketua,
            anggota,
            tahun,
            sumber_dana,
            jumlah_dana
        FROM penelitian
        WHERE 1=1";

        $bindings = [];

        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        $sql .= " ORDER BY tahun DESC";

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Build query for pengabdian data
     */
    protected function buildPengabdianQuery(array $filters): array
    {
        $sql = "SELECT 
            judul,
            ketua,
            anggota,
            tahun,
            sumber_dana,
            jumlah_dana
        FROM pengabdian
        WHERE 1=1";

        $bindings = [];

        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        $sql .= " ORDER BY tahun DESC";

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Build query for publikasi data
     */
    protected function buildPublikasiQuery(array $filters): array
    {
        $sql = "SELECT 
            judul,
            penulis,
            tahun,
            jenis,
            penerbit,
            url
        FROM publikasi
        WHERE 1=1";

        $bindings = [];

        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        $sql .= " ORDER BY tahun DESC";

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Build query for lulusan data
     */
    protected function buildLulusanQuery(array $filters): array
    {
        $sql = "SELECT 
            nim,
            nama,
            tahun_lulus,
            ipk,
            lama_studi,
            prodi_id
        FROM lulusan
        WHERE 1=1";

        $bindings = [];

        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? '';

            if ($field && $value) {
                $sql .= " AND {$field} {$operator} ?";
                $bindings[] = $value;
            }
        }

        $sql .= " ORDER BY tahun_lulus DESC";

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Build custom query
     */
    protected function buildCustomQuery(array $dataSource, array $filters): array
    {
        $sql = $dataSource['query'] ?? '';

        if (empty($sql)) {
            throw new \Exception('Custom query tidak ditemukan');
        }

        // Add filters to WHERE clause
        $bindings = [];
        if (!empty($filters)) {
            $hasWhere = stripos($sql, 'WHERE') !== false;

            foreach ($filters as $filter) {
                $field = $filter['field'] ?? '';
                $operator = $filter['operator'] ?? '=';
                $value = $filter['value'] ?? '';

                if ($field && $value) {
                    if (!$hasWhere) {
                        $sql .= " WHERE {$field} {$operator} ?";
                        $hasWhere = true;
                    } else {
                        $sql .= " AND {$field} {$operator} ?";
                    }
                    $bindings[] = $value;
                }
            }
        }

        return ['sql' => $sql, 'bindings' => $bindings];
    }

    /**
     * Get column mapping for data type
     */
    protected function getColumnsForType(string $type): array
    {
        switch ($type) {
            case 'mahasiswa':
                return ['nim', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'prodi_id', 'status', 'tahun_masuk'];
            case 'dosen':
                return ['nidn', 'nama', 'jenis_kelamin', 'pendidikan_terakhir', 'jabatan_akademik', 'status_kepegawaian', 'prodi_id'];
            case 'penelitian':
                return ['judul', 'ketua', 'anggota', 'tahun', 'sumber_dana', 'jumlah_dana'];
            case 'pengabdian':
                return ['judul', 'ketua', 'anggota', 'tahun', 'sumber_dana', 'jumlah_dana'];
            case 'publikasi':
                return ['judul', 'penulis', 'tahun', 'jenis', 'penerbit', 'url'];
            case 'lulusan':
                return ['nim', 'nama', 'tahun_lulus', 'ipk', 'lama_studi', 'prodi_id'];
            default:
                // For custom queries, try to get all columns from first row
                return [];
        }
    }
}
