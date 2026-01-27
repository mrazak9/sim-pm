<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BorangMapping;
use App\Models\BorangMappingColumn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class BorangMappingController extends Controller
{
    /**
     * Get semua mapping
     */
    public function index(Request $request)
    {
        try {
            $query = BorangMapping::query();

            // Filter by edition
            if ($request->has('kodebanpt')) {
                $query->byEdition($request->kodebanpt);
            }

            // Filter by answer type
            if ($request->has('tipejwbn')) {
                $query->byAnswerType($request->tipejwbn);
            }

            // Filter active only
            if ($request->boolean('active', true)) {
                $query->active();
            }

            $mappings = $query->orderBy('kodebanpt')->orderBy('nobutir')->get();

            return response()->json([
                'success' => true,
                'data' => $mappings,
                'count' => $mappings->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get mappings', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil mapping',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get mapping tertentu dengan columns
     */
    public function show(Request $request, string $kodebanpt, string $nobutir)
    {
        try {
            $mapping = BorangMapping::getMapping($kodebanpt, $nobutir);

            if (!$mapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mapping tidak ditemukan',
                ], 404);
            }

            // Get columns
            $columns = BorangMappingColumn::getColumnsByMapping($kodebanpt, $nobutir);

            return response()->json([
                'success' => true,
                'data' => $mapping,
                'columns' => $columns,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get mapping', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil mapping',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Create mapping baru dengan columns
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kodebanpt' => 'required|string|max:7',
                'nobutir' => 'required|string|max:10',
                'source_query' => 'nullable|string',
                'source_table' => 'nullable|string|max:100',
                'is_complex' => 'nullable|in:Y,N',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean',
                'db_connection' => 'nullable|string|in:simmutu,siakad,mutu,gate,akademik,sdm',
                'columns' => 'required|array|min:1',
                'columns.*.column_number' => 'required|integer|min:1|max:20',
                'columns.*.label' => 'required|string|max:100',
                'columns.*.column_type' => 'required|in:TB,TA,RB,IT,NA',
                'columns.*.is_pulled' => 'required|in:Y,N',
                'columns.*.source_column' => 'nullable|string|max:100',
                'columns.*.options' => 'nullable|array',
            ]);

            // Convert boolean to Y/N for database
            if (isset($validated['is_active'])) {
                $validated['is_active'] = $validated['is_active'] ? 'Y' : 'N';
            } else {
                $validated['is_active'] = 'Y';
            }

            // Check for unique combination of kodebanpt and nobutir
            $exists = BorangMapping::where('kodebanpt', $validated['kodebanpt'])
                ->where('nobutir', $validated['nobutir'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mapping untuk edition dan butir ini sudah ada',
                ], 422);
            }

            // Start transaction
            DB::connection('simmutu')->beginTransaction();

            try {
                // Create mapping
                $mapping = BorangMapping::create([
                    'kodebanpt' => $validated['kodebanpt'],
                    'nobutir' => $validated['nobutir'],
                    'source_query' => $validated['source_query'] ?? null,
                    'source_table' => $validated['source_table'] ?? null,
                    'is_complex' => $validated['is_complex'] ?? 'N',
                    'description' => $validated['description'] ?? null,
                    'is_active' => $validated['is_active'],
                    'db_connection' => $validated['db_connection'] ?? 'simmutu',
                ]);

                // Create columns
                foreach ($validated['columns'] as $column) {
                    BorangMappingColumn::create([
                        'kodebanpt' => $validated['kodebanpt'],
                        'nobutir' => $validated['nobutir'],
                        'column_number' => $column['column_number'],
                        'label' => $column['label'],
                        'column_type' => $column['column_type'],
                        'is_pulled' => $column['is_pulled'],
                        'source_column' => ($column['is_pulled'] === 'Y') ? $column['source_column'] : null,
                        'options' => ($column['is_pulled'] === 'N') ? $column['options'] : null,
                        'is_active' => 'Y',
                    ]);
                }

                DB::connection('simmutu')->commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Mapping berhasil dibuat',
                    'data' => $mapping,
                ], 201);
            } catch (\Exception $e) {
                DB::connection('simmutu')->rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Failed to create mapping', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat mapping',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Update mapping dengan columns
     */
    public function update(Request $request, string $kodebanpt, string $nobutir)
    {
        try {
            $mapping = BorangMapping::getMapping($kodebanpt, $nobutir);

            if (!$mapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mapping tidak ditemukan',
                ], 404);
            }

            // Check if mapping has existing data
            $dataCount = DB::connection('simmutu')
                ->table('mutu.borang_data')
                ->where('kodebanpt', $kodebanpt)
                ->where('nobutir', $nobutir)
                ->count();

            if ($dataCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Mapping tidak bisa diedit karena sudah ada {$dataCount} data yang menggunakannya. Silakan hapus data terlebih dahulu atau buat mapping baru.",
                    'data_count' => $dataCount,
                ], 422);
            }

            $validated = $request->validate([
                'source_query' => 'nullable|string',
                'source_table' => 'nullable|string|max:100',
                'is_complex' => 'nullable|in:Y,N',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean',
                'db_connection' => 'nullable|string|in:simmutu,siakad,mutu,gate,akademik,sdm',
                'columns' => 'required|array|min:1',
                'columns.*.column_number' => 'required|integer|min:1|max:20',
                'columns.*.label' => 'required|string|max:100',
                'columns.*.column_type' => 'required|in:TB,TA,RB,IT,NA',
                'columns.*.is_pulled' => 'required|in:Y,N',
                'columns.*.source_column' => 'nullable|string|max:100',
                'columns.*.options' => 'nullable|array',
            ]);

            // Convert boolean to Y/N for database
            if (isset($validated['is_active'])) {
                $validated['is_active'] = $validated['is_active'] ? 'Y' : 'N';
            }

            // Start transaction
            DB::connection('simmutu')->beginTransaction();

            try {
                // Update mapping
                $mapping->update([
                    'source_query' => $validated['source_query'] ?? $mapping->source_query,
                    'source_table' => $validated['source_table'] ?? $mapping->source_table,
                    'is_complex' => $validated['is_complex'] ?? $mapping->is_complex,
                    'description' => $validated['description'] ?? $mapping->description,
                    'is_active' => $validated['is_active'] ?? $mapping->is_active,
                    'db_connection' => $validated['db_connection'] ?? $mapping->db_connection,
                ]);

                // Delete old columns
                BorangMappingColumn::where('kodebanpt', $kodebanpt)
                    ->where('nobutir', $nobutir)
                    ->delete();

                // Create new columns
                foreach ($validated['columns'] as $column) {
                    BorangMappingColumn::create([
                        'kodebanpt' => $kodebanpt,
                        'nobutir' => $nobutir,
                        'column_number' => $column['column_number'],
                        'label' => $column['label'],
                        'column_type' => $column['column_type'],
                        'is_pulled' => $column['is_pulled'],
                        'source_column' => ($column['is_pulled'] === 'Y') ? $column['source_column'] : null,
                        'options' => ($column['is_pulled'] === 'N') ? $column['options'] : null,
                        'is_active' => 'Y',
                    ]);
                }

                DB::connection('simmutu')->commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Mapping berhasil diupdate',
                    'data' => $mapping,
                ]);
            } catch (\Exception $e) {
                DB::connection('simmutu')->rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Failed to update mapping', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate mapping',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete mapping
     */
    public function destroy(Request $request, string $kodebanpt, string $nobutir)
    {
        try {
            $mapping = BorangMapping::getMapping($kodebanpt, $nobutir);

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
        } catch (\Exception $e) {
            Log::error('Failed to delete mapping', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus mapping',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get data count untuk mapping tertentu
     */
    public function getDataCount(Request $request, string $kodebanpt, string $nobutir)
    {
        try {
            $count = DB::connection('simmutu')
                ->table('mutu.borang_data')
                ->where('kodebanpt', $kodebanpt)
                ->where('nobutir', $nobutir)
                ->count();

            return response()->json([
                'success' => true,
                'data_count' => $count,
                'can_edit' => $count === 0,
                'message' => $count > 0
                    ? "Mapping ini memiliki {$count} data yang menggunakannya"
                    : 'Mapping dapat diedit',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get data count', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data count',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete all data untuk mapping tertentu
     */
    public function deleteAllData(Request $request, string $kodebanpt, string $nobutir)
    {
        try {
            $deleted = DB::connection('simmutu')
                ->table('mutu.borang_data')
                ->where('kodebanpt', $kodebanpt)
                ->where('nobutir', $nobutir)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$deleted} data",
                'deleted_count' => $deleted,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete all data', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get butir untuk edition tertentu (exclude yang sudah di-mapping)
     */
    public function getButirByEdition(Request $request, string $kodebanpt)
    {
        try {
            $include = $request->query('include');

            // Get all butir for this edition
            $allButir = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->select('nobutir', 'kodebanpt', 'butirbanpt', 'tipejwbn')
                ->where('kodebanpt', $kodebanpt)
                ->orderBy('nourut')
                ->orderBy('nobutir')
                ->get();

            // Get butir yang sudah di-mapping
            $mappedButir = BorangMapping::where('kodebanpt', $kodebanpt)
                ->pluck('nobutir')
                ->toArray();

            // Filter: hanya tampilkan butir yang belum di-mapping
            $availableButir = $allButir->filter(function ($butir) use ($mappedButir) {
                return !in_array($butir->nobutir, $mappedButir);
            })->values();

            if ($include) {
                $included = $allButir->firstWhere('nobutir', $include);
                if ($included && !$availableButir->contains('nobutir', $include)) {
                    $availableButir->push($included);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $availableButir,
                'count' => $availableButir->count(),
                'total_butir' => $allButir->count(),
                'mapped_count' => count($mappedButir),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get butir by edition', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil butir',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get semua edition yang tersedia
     */
    public function getEditions(Request $request)
    {
        try {
            $edisiFrom = $request->query('edisi_from');
            $edisiTo = $request->query('edisi_to');
            $kodelevel = $request->query('kodelevel');

            $unitCounts = DB::connection('simmutu')
                ->table('mutu.bp_settingborang_ui')
                ->select('kodebanpt', DB::raw('COUNT(DISTINCT kodeunit) as unit_count'))
                ->groupBy('kodebanpt');

            $editions = DB::connection('simmutu')
                ->table('mutu.bp_banpt as b')
                ->leftJoinSub($unitCounts, 's', function ($join) {
                    $join->on('b.kodebanpt', '=', 's.kodebanpt');
                })
                ->select(
                    'b.kodebanpt',
                    'b.namabanpt',
                    'b.edisi',
                    'b.program',
                    'b.kodelevel',
                    'b.kodejenisbuku',
                    'b.jenisedisi',
                    'b.keterangan',
                    'b.isaktif',
                    DB::raw('COALESCE(s.unit_count, 0) as unit_count')
                )
                ->where('b.isaktif', 'Y')
                ->when($kodelevel, function ($query) use ($kodelevel) {
                    $query->where('b.kodelevel', $kodelevel);
                })
                ->orderByDesc('unit_count')
                ->orderBy('b.kodebanpt')
                ->when($edisiFrom, function ($query) use ($edisiFrom) {
                    $year = (int) $edisiFrom;
                    if ($year > 0) {
                        $query->whereYear('b.edisi', '>=', $year);
                    }
                })
                ->when($edisiTo, function ($query) use ($edisiTo) {
                    $year = (int) $edisiTo;
                    if ($year > 0) {
                        $query->whereYear('b.edisi', '<=', $year);
                    }
                })
                ->get();

            return response()->json([
                'success' => true,
                'data' => $editions,
                'count' => $editions->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get editions', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil edition',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get detail edition (units + mapping stats)
     */
    public function getEditionDetail(Request $request, string $kodebanpt)
    {
        try {
            $edition = DB::connection('simmutu')
                ->table('mutu.bp_banpt')
                ->select(
                    'kodebanpt',
                    'namabanpt',
                    'edisi',
                    'program',
                    'kodelevel',
                    'kodejenisbuku',
                    'jenisedisi',
                    'keterangan',
                    'isaktif'
                )
                ->where('kodebanpt', $kodebanpt)
                ->first();

            if (!$edition) {
                return response()->json([
                    'success' => false,
                    'message' => 'Edisi tidak ditemukan',
                ], 404);
            }

            $units = DB::connection('simmutu')
                ->table('mutu.bp_settingborang_ui as s')
                ->join('mutu.ms_unit as u', 's.kodeunit', '=', 'u.kodeunit')
                ->select(
                    'u.idunit',
                    'u.kodeunit',
                    'u.namaunit',
                    'u.program',
                    DB::raw('MAX(s.periodebanpt) as periodebanpt')
                )
                ->where('s.kodebanpt', $kodebanpt)
                ->groupBy('u.kodeunit', 'u.namaunit', 'u.program')
                ->orderBy('u.namaunit')
                ->get();

            $totalButir = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->where('kodebanpt', $kodebanpt)
                ->count();

            $mappedCount = BorangMapping::where('kodebanpt', $kodebanpt)
                ->where('is_active', 'Y')
                ->count();

            $unmappedCount = max($totalButir - $mappedCount, 0);

            return response()->json([
                'success' => true,
                'data' => [
                    'edition' => $edition,
                    'units' => $units,
                    'stats' => [
                        'mapped_count' => $mappedCount,
                        'total_butir' => $totalButir,
                        'unmapped_count' => $unmappedCount,
                    ],
                ],
                'unit_count' => $units->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get edition detail', [
                'kodebanpt' => $kodebanpt,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail edisi',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get semua answer types
     */
    public function getAnswerTypes(Request $request)
    {
        try {
            $types = BorangMapping::getAvailableAnswerTypes();

            return response()->json([
                'success' => true,
                'data' => $types,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get answer types', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil tipe jawaban',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get mapping untuk edition tertentu
     */
    public function getByEdition(Request $request, string $kodebanpt)
    {
        try {
            $mappings = DB::connection('simmutu')
                ->table('mutu.borang_mapping as m')
                ->leftJoin('mutu.bp_butirbanpt as b', function ($join) {
                    $join->on('m.kodebanpt', '=', 'b.kodebanpt')
                        ->on('m.nobutir', '=', 'b.nobutir');
                })
                ->leftJoin('mutu.borang_mapping_columns as c', function ($join) {
                    $join->on('m.kodebanpt', '=', 'c.kodebanpt')
                        ->on('m.nobutir', '=', 'c.nobutir')
                        ->where('c.is_active', 'Y');
                })
                ->select(
                    'm.kodebanpt',
                    'm.nobutir',
                    'm.is_active',
                    'b.butirbanpt',
                    DB::raw('COUNT(c.column_number) as column_count')
                )
                ->where('m.kodebanpt', $kodebanpt)
                ->where('m.is_active', 'Y')
                ->groupBy('m.kodebanpt', 'm.nobutir', 'm.is_active', 'b.butirbanpt')
                ->orderBy('m.nobutir')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $mappings,
                'count' => $mappings->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get mappings by edition', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil mapping',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Test query connection
     */
    public function testQuery(Request $request)
    {
        try {
            $validated = $request->validate([
                'source_query' => 'required|string',
                'db_connection' => 'nullable|string|in:simmutu,siakad,mutu,gate,akademik,sdm',
                'kodeunit' => 'nullable|string|max:10',
                'unit_filter_param' => 'nullable|string|in:kodeunit,namaunit,idunit',
                'unit_filter_value' => 'nullable|string|max:255',
            ]);

            $connection = $validated['db_connection'] ?? 'simmutu';
            $query = strtoupper($validated['source_query']);

            // Protect against querying user tables
            $protectedTables = ['gate.sc_user', 'siakad.sc_user', 'mutu.sc_user', 'akademik.sc_user', 'sdm.sc_user', 'legacy.sc_user'];
            foreach ($protectedTables as $table) {
                if (stripos($query, $table) !== false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Access denied: Cannot query user tables for security reasons',
                    ], 403);
                }
            }

            $bindings = [];
            $query = $validated['source_query'];
            $unitParam = $validated['unit_filter_param'] ?? null;
            $unitValue = $validated['unit_filter_value'] ?? null;

            if (stripos($query, ':kodeunit') !== false) {
                $bindings['kodeunit'] = $validated['kodeunit'] ?? null;
                if ($unitParam === 'kodeunit' && !empty($unitValue)) {
                    $bindings['kodeunit'] = $unitValue;
                }
                if (empty($bindings['kodeunit'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Query membutuhkan parameter :kodeunit. Isi kodeunit untuk testing.',
                    ], 400);
                }
            }

            if (stripos($query, ':namaunit') !== false) {
                $bindings['namaunit'] = $unitParam === 'namaunit' ? $unitValue : null;
                if (empty($bindings['namaunit'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Query membutuhkan parameter :namaunit. Isi namaunit untuk testing.',
                    ], 400);
                }
            }

            if (stripos($query, ':idunit') !== false) {
                $bindings['idunit'] = $unitParam === 'idunit' ? $unitValue : null;
                if (empty($bindings['idunit'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Query membutuhkan parameter :idunit. Isi idunit untuk testing.',
                    ], 400);
                }
            }

            // Execute the query on specified connection
            $results = DB::connection($connection)->select($validated['source_query'], $bindings);

            return response()->json([
                'success' => true,
                'message' => 'Query executed successfully',
                'count' => count($results),
                'data' => array_slice($results, 0, 5), // Return first 5 rows
                'columns' => count($results) > 0 ? array_keys((array)$results[0]) : [],
                'connection' => $connection,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to test query', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Query execution failed',
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}


