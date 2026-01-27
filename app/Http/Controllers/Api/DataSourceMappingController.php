<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataSourceMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DataSourceMappingController extends Controller
{
    /**
     * Display a listing of mappings
     */
    public function index(Request $request)
    {
        $query = DataSourceMapping::query();

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by connection
        if ($request->has('connection')) {
            $query->where('connection', $request->connection);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 15);

        if ($perPage === 'all') {
            $mappings = $query->orderBy('priority', 'desc')
                ->orderBy('type')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $mappings,
            ]);
        }

        $mappings = $query->orderBy('priority', 'desc')
            ->orderBy('type')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $mappings->items(),
            'meta' => [
                'current_page' => $mappings->currentPage(),
                'last_page' => $mappings->lastPage(),
                'per_page' => $mappings->perPage(),
                'total' => $mappings->total(),
            ],
        ]);
    }

    /**
     * Store a newly created mapping
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:mahasiswa,dosen,penelitian,pengabdian,publikasi,lulusan,custom',
            'connection' => 'required|string|in:siakad,gate,simmutu,mutu',
            'table_name' => 'required|string|max:255',
            'column_mappings' => 'required|array',
            'default_filters' => 'nullable|array',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'priority' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $mapping = DataSourceMapping::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Mapping berhasil dibuat',
            'data' => $mapping,
        ], 201);
    }

    /**
     * Display the specified mapping
     */
    public function show($id)
    {
        $mapping = DataSourceMapping::find($id);

        if (!$mapping) {
            return response()->json([
                'success' => false,
                'message' => 'Mapping tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $mapping,
        ]);
    }

    /**
     * Update the specified mapping
     */
    public function update(Request $request, $id)
    {
        $mapping = DataSourceMapping::find($id);

        if (!$mapping) {
            return response()->json([
                'success' => false,
                'message' => 'Mapping tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'type' => 'string|in:mahasiswa,dosen,penelitian,pengabdian,publikasi,lulusan,custom',
            'connection' => 'string|in:siakad,gate,simmutu,mutu',
            'table_name' => 'string|max:255',
            'column_mappings' => 'array',
            'default_filters' => 'nullable|array',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'priority' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $mapping->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Mapping berhasil diupdate',
            'data' => $mapping,
        ]);
    }

    /**
     * Remove the specified mapping
     */
    public function destroy($id)
    {
        $mapping = DataSourceMapping::find($id);

        if (!$mapping) {
            return response()->json([
                'success' => false,
                'message' => 'Mapping tidak ditemukan',
            ], 404);
        }

        $mapping->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mapping berhasil dihapus',
        ]);
    }

    /**
     * Get available types and connections
     */
    public function options()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'types' => DataSourceMapping::getAvailableTypes(),
                'connections' => DataSourceMapping::getAvailableConnections(),
            ],
        ]);
    }

    /**
     * Toggle active status
     */
    public function toggleActive($id)
    {
        $mapping = DataSourceMapping::find($id);

        if (!$mapping) {
            return response()->json([
                'success' => false,
                'message' => 'Mapping tidak ditemukan',
            ], 404);
        }

        $mapping->is_active = !$mapping->is_active;
        $mapping->save();

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diubah',
            'data' => $mapping,
        ]);
    }

    /**
     * Test connection and validate mapping
     */
    public function testConnection($id)
    {
        $mapping = DataSourceMapping::find($id);

        if (!$mapping) {
            return response()->json([
                'success' => false,
                'message' => 'Mapping tidak ditemukan',
            ], 404);
        }

        try {
            $connection = $mapping->connection;
            $tableName = $mapping->table_name;
            $columnMappings = $mapping->column_mappings;

            // Test 1: Check if connection exists
            try {
                DB::connection($connection)->getPdo();
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Koneksi database gagal',
                    'error' => 'Database connection "' . $connection . '" tidak dapat diakses',
                    'details' => $e->getMessage(),
                ]);
            }

            // Test 2: Check if table exists (support schema.table format)
            $tableExists = false;
            $actualTableName = $tableName;
            $schemaName = 'public'; // default schema

            // Check if table name includes schema (e.g., sdm.v_pegawai)
            if (strpos($tableName, '.') !== false) {
                list($schemaName, $actualTableName) = explode('.', $tableName, 2);
            }

            try {
                // For PostgreSQL with schema
                $tableExists = DB::connection($connection)
                    ->select("SELECT EXISTS (
                        SELECT FROM information_schema.tables 
                        WHERE table_schema = ? 
                        AND table_name = ?
                    )", [$schemaName, $actualTableName]);

                $tableExists = $tableExists[0]->exists ?? false;
            } catch (\Exception $e) {
                // Fallback to standard check (for non-PostgreSQL)
                $tableExists = DB::connection($connection)
                    ->getSchemaBuilder()
                    ->hasTable($tableName);
            }

            if (!$tableExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tabel tidak ditemukan',
                    'error' => 'Tabel "' . $tableName . '" tidak ada di database ' . $connection,
                    'hint' => 'Pastikan format: schema.table (contoh: sdm.v_pegawai) atau table saja untuk schema public',
                ]);
            }

            // Test 3: Get all columns in the table (support schema)
            try {
                // For PostgreSQL with schema
                $tableColumns = DB::connection($connection)
                    ->select("SELECT column_name 
                        FROM information_schema.columns 
                        WHERE table_schema = ? 
                        AND table_name = ?
                        ORDER BY ordinal_position", [$schemaName, $actualTableName]);

                $tableColumns = array_map(function ($col) {
                    return $col->column_name;
                }, $tableColumns);
            } catch (\Exception $e) {
                // Fallback to standard method
                $tableColumns = DB::connection($connection)
                    ->getSchemaBuilder()
                    ->getColumnListing($tableName);
            }

            // Test 4: Check if mapped columns exist
            $missingColumns = [];
            $validColumns = [];

            foreach ($columnMappings as $localCol => $externalCol) {
                if (!in_array($externalCol, $tableColumns)) {
                    $missingColumns[] = $externalCol;
                } else {
                    $validColumns[] = $externalCol;
                }
            }

            // Test 5: Try to execute a simple query
            $queryTest = null;
            try {
                $selectColumns = implode(', ', array_values($columnMappings));
                $sql = "SELECT {$selectColumns} FROM {$tableName} LIMIT 1";
                $result = DB::connection($connection)->select($sql);
                $queryTest = [
                    'success' => true,
                    'sql' => $sql,
                    'row_count' => count($result),
                ];
            } catch (\Exception $e) {
                $queryTest = [
                    'success' => false,
                    'error' => $e->getMessage(),
                ];
            }

            // Build response
            $allValid = empty($missingColumns) && $queryTest['success'];

            return response()->json([
                'success' => $allValid,
                'message' => $allValid
                    ? 'Semua test berhasil! Mapping valid dan siap digunakan.'
                    : 'Test selesai dengan warning. Periksa detail di bawah.',
                'data' => [
                    'connection' => [
                        'name' => $connection,
                        'status' => 'connected',
                        'message' => 'Koneksi berhasil',
                    ],
                    'table' => [
                        'name' => $tableName,
                        'exists' => true,
                        'total_columns' => count($tableColumns),
                        'columns' => $tableColumns,
                    ],
                    'mapping' => [
                        'total_mapped' => count($columnMappings),
                        'valid_columns' => $validColumns,
                        'missing_columns' => $missingColumns,
                        'all_valid' => empty($missingColumns),
                    ],
                    'query_test' => $queryTest,
                ],
                'warnings' => !empty($missingColumns)
                    ? ['Kolom tidak ditemukan: ' . implode(', ', $missingColumns)]
                    : [],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test koneksi gagal',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test connection without mapping ID (for form validation)
     */
    public function testConnectionDirect(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection' => 'required|string',
            'table_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $connection = $request->connection;
            $tableName = $request->table_name;

            // Test connection
            try {
                DB::connection($connection)->getPdo();
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Koneksi database gagal: ' . $e->getMessage(),
                ], 400);
            }

            // Check if table exists
            $actualTableName = $tableName;
            $schemaName = 'public';

            if (strpos($tableName, '.') !== false) {
                list($schemaName, $actualTableName) = explode('.', $tableName, 2);
            }

            try {
                $tableExists = DB::connection($connection)
                    ->select("SELECT EXISTS (
                        SELECT FROM information_schema.tables 
                        WHERE table_schema = ? 
                        AND table_name = ?
                    )", [$schemaName, $actualTableName]);

                $tableExists = $tableExists[0]->exists ?? false;
            } catch (\Exception $e) {
                $tableExists = DB::connection($connection)
                    ->getSchemaBuilder()
                    ->hasTable($tableName);
            }

            if (!$tableExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tabel "' . $tableName . '" tidak ditemukan di database ' . $connection,
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Koneksi berhasil! Tabel ditemukan.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test koneksi gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sample data from mapping (for form preview)
     * Mengambil SEMUA kolom dari tabel, bukan hanya yang di-map
     */
    public function getSampleData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection' => 'required|string',
            'table_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $connection = $request->connection;
            $tableName = $request->table_name;
            $limit = 5;

            // Get sample data - SELECT * untuk mendapatkan semua kolom
            $results = DB::connection($connection)
                ->table($tableName)
                ->limit($limit)
                ->get();

            // Convert to array
            $data = array_map(function ($row) {
                return (array) $row;
            }, $results->toArray());

            // Get total count
            $totalCount = DB::connection($connection)
                ->table($tableName)
                ->count();

            return response()->json([
                'success' => true,
                'message' => 'Sample data berhasil diambil',
                'data' => [
                    'count' => count($data),
                    'total_available' => $totalCount,
                    'data' => $data,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sample data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get mapped sample data (only columns that are mapped)
     * Mengambil hanya kolom yang ada di column_mappings
     */
    public function getMappedSampleData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection' => 'required|string',
            'table_name' => 'required|string',
            'column_mappings' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $connection = $request->connection;
            $tableName = $request->table_name;
            $columnMappings = $request->column_mappings;
            $limit = 5;

            // Extract external column names from mappings
            $externalColumns = array_values($columnMappings);

            if (empty($externalColumns)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada kolom yang di-map',
                ], 400);
            }

            // Build SELECT query with only mapped columns
            $selectColumns = implode(', ', array_map(function ($col) {
                return '"' . $col . '"';
            }, $externalColumns));

            $sql = "SELECT {$selectColumns} FROM {$tableName} LIMIT {$limit}";

            // Execute query
            $results = DB::connection($connection)->select($sql);

            // Convert to array
            $data = array_map(function ($row) {
                return (array) $row;
            }, $results);

            // Get total count
            $totalCount = DB::connection($connection)
                ->table($tableName)
                ->count();

            return response()->json([
                'success' => true,
                'message' => 'Sample data sesuai mapping berhasil diambil',
                'data' => [
                    'count' => count($data),
                    'total_available' => $totalCount,
                    'mapped_columns' => $externalColumns,
                    'data' => $data,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sample data: ' . $e->getMessage(),
            ], 500);
        }
    }
}

