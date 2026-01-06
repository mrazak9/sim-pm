<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BorangMapping;
use App\Models\BorangData;
use App\Models\BorangSyncLog;
use App\Services\BorangStructureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BorangController extends Controller
{
    protected $structureService;

    public function __construct(BorangStructureService $structureService)
    {
        $this->structureService = $structureService;
    }

    /**
     * Get hierarchical structure of butir for an edition
     * 
     * @param string $kodebanpt Edition code
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStructure(string $kodebanpt)
    {
        try {
            $structure = $this->structureService->getStructure($kodebanpt);
            $countByLevel = $this->structureService->getCountByLevel($kodebanpt);

            return response()->json([
                'success' => true,
                'data' => [
                    'kodebanpt' => $kodebanpt,
                    'structure' => $structure,
                    'count_by_level' => $countByLevel,
                    'total_butir' => array_sum($countByLevel),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get borang structure', [
                'kodebanpt' => $kodebanpt,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil struktur borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get borang form untuk periode, unit, edition, dan butir tertentu
     */
    public function show(Request $request, string $periodebanpt, string $kodebanpt, string $kodeunit, string $nobutir)
    {
        try {
            // Get mapping
            $mapping = BorangMapping::getMapping($kodebanpt, $nobutir);
            if (!$mapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mapping tidak ditemukan',
                ], 404);
            }

            // Check if tipejwbn is set, if not return error
            if (empty($mapping->tipejwbn)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mapping tidak lengkap: tipejwbn tidak ditemukan. Silakan lengkapi mapping terlebih dahulu.',
                ], 400);
            }

            // Get existing data
            $data = BorangData::getData($periodebanpt, $kodeunit, $kodebanpt, $nobutir);

            // Get column labels
            $labels = $mapping->getColumnLabels();

            // Prepare response
            $response = [
                'success' => true,
                'data' => [
                    'mapping' => $mapping,
                    'data' => $data,
                    'labels' => $labels,
                    'type' => $mapping->tipejwbn,
                ],
            ];

            // Jika perlu tarik data, tambahkan data yang ditarik
            if ($mapping->requiresDataPulling()) {
                try {
                    $pulledData = DB::connection('siakad')->select(DB::raw($mapping->source_query));
                    $response['data']['pulled_data'] = $pulledData;
                } catch (\Exception $e) {
                    Log::error('Failed to pull data', [
                        'mapping_id' => $mapping->id,
                        'error' => $e->getMessage(),
                    ]);
                    $response['data']['pulled_data'] = [];
                    $response['data']['pull_error'] = $e->getMessage();
                }
            }

            return response()->json($response);
        } catch (\Exception $e) {
            Log::error('Failed to get borang form', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil form borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Store/update borang data
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'required|string|max:10',
                'kodebanpt' => 'required|string|max:7',
                'nobutir' => 'required|string|max:10',
                'data' => 'required|array',
            ]);

            // Get atau create data
            $data = BorangData::getData(
                $validated['periodebanpt'],
                $validated['kodeunit'],
                $validated['kodebanpt'],
                $validated['nobutir']
            );

            if (!$data) {
                $data = new BorangData([
                    'periodebanpt' => $validated['periodebanpt'],
                    'kodeunit' => $validated['kodeunit'],
                    'kodebanpt' => $validated['kodebanpt'],
                    'nobutir' => $validated['nobutir'],
                ]);
            }

            // Set data columns
            foreach ($validated['data'] as $columnName => $value) {
                $data->setColumn($columnName, $value);
            }

            // Set audit trail
            $data->updated_by = auth()->user()->id ?? 'system';
            if (!$data->created_by) {
                $data->created_by = auth()->user()->id ?? 'system';
            }

            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Data borang berhasil disimpan',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to store borang data', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete borang data untuk butir tertentu
     */
    public function destroy(Request $request, string $periodebanpt, string $kodebanpt, string $kodeunit, string $nobutir)
    {
        try {
            $deleted = BorangData::where('periodebanpt', $periodebanpt)
                ->where('kodeunit', $kodeunit)
                ->where('kodebanpt', $kodebanpt)
                ->where('nobutir', $nobutir)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data borang berhasil dihapus',
                'deleted' => $deleted,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete borang data', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get semua data borang untuk periode dan unit
     */
    public function getByPeriodeAndUnit(Request $request, string $periodebanpt, string $kodeunit)
    {
        try {
            $dataList = BorangData::getDataByPeriodeAndUnit($periodebanpt, $kodeunit);

            return response()->json([
                'success' => true,
                'data' => $dataList,
                'count' => $dataList->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get borang data', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Copy data dari periode sebelumnya
     */
    public function copyFromPreviousPeriode(Request $request)
    {
        try {
            $validated = $request->validate([
                'from_periode' => 'required|string|max:10',
                'to_periode' => 'required|string|max:10',
                'kodeunit' => 'required|string|max:10',
                'kodebanpt' => 'required|string|max:7',
            ]);

            $copied = BorangData::copyFromPreviousPeriode(
                $validated['from_periode'],
                $validated['to_periode'],
                $validated['kodeunit'],
                $validated['kodebanpt']
            );

            // Log sync
            BorangSyncLog::create([
                'periodebanpt' => $validated['to_periode'],
                'kodeunit' => $validated['kodeunit'],
                'kodebanpt' => $validated['kodebanpt'],
                'sync_type' => 'copy',
                'status' => 'success',
                'total_records' => $copied,
                'synced_records' => $copied,
                'failed_records' => 0,
                'triggered_by' => auth()->user()->id ?? 'system',
                'triggered_from' => 'API',
            ]);

            return response()->json([
                'success' => true,
                'message' => "Data berhasil dicopy dari periode {$validated['from_periode']} ke {$validated['to_periode']}",
                'copied' => $copied,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to copy borang data', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengcopy data borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete semua data borang untuk periode dan unit
     */
    public function deleteAll(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'required|string|max:10',
                'kodebanpt' => 'nullable|string|max:7',
            ]);

            if ($validated['kodebanpt'] ?? null) {
                $deleted = BorangData::deleteByPeriodeUnitAndEdition(
                    $validated['periodebanpt'],
                    $validated['kodeunit'],
                    $validated['kodebanpt']
                );
            } else {
                $deleted = BorangData::deleteByPeriodeAndUnit(
                    $validated['periodebanpt'],
                    $validated['kodeunit']
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Semua data borang berhasil dihapus',
                'deleted' => $deleted,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete all borang data', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus semua data borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Pull data dari database eksternal
     */
    public function pullData(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'required|string|max:10',
                'kodebanpt' => 'required|string|max:7',
                'nobutir' => 'required|string|max:10',
            ]);

            // Get mapping
            $mapping = BorangMapping::getMapping($validated['kodebanpt'], $validated['nobutir']);
            if (!$mapping || !$mapping->requiresDataPulling()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mapping tidak ditemukan atau tidak perlu tarik data',
                ], 404);
            }

            // Create sync log
            $syncLog = BorangSyncLog::create([
                'periodebanpt' => $validated['periodebanpt'],
                'kodeunit' => $validated['kodeunit'],
                'kodebanpt' => $validated['kodebanpt'],
                'nobutir' => $validated['nobutir'],
                'sync_type' => 'pull',
                'source_table' => $mapping->source_table,
                'status' => 'pending',
                'triggered_by' => auth()->user()->id ?? 'system',
                'triggered_from' => 'API',
            ]);

            $syncLog->markAsStarted()->save();

            try {
                // Pull data
                $pulledData = DB::connection('siakad')->select(DB::raw($mapping->source_query));

                $syncLog->total_records = count($pulledData);
                $syncLog->synced_records = count($pulledData);
                $syncLog->markAsCompleted()->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil ditarik',
                    'data' => $pulledData,
                    'count' => count($pulledData),
                ]);
            } catch (\Exception $e) {
                $syncLog->markAsFailed($e->getMessage(), $e->getTraceAsString())->save();

                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Failed to pull data', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menarik data',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get periode aktif untuk pengisian
     */
    public function getPeriodeList()
    {
        try {
            $periode = DB::connection('legacy')
                ->table('mutu.bp_periodebanpt')
                ->select('periodebanpt', 'namaperiodebanpt')
                ->where('isaktif', 'Y')
                ->orderBy('periodebanpt', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $periode,
                'count' => $periode->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get periode list', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar periode',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get edisi untuk periode tertentu (dari mapping unit)
     */
    public function getEdisiByPeriode(string $periodebanpt)
    {
        try {
            $edisi = DB::connection('legacy')
                ->table('mutu.borang_mapping as bm')
                ->leftJoin('bp_banpt as bp', 'bm.kodebanpt', '=', 'bp.kodebanpt')
                ->distinct()
                ->select(
                    'bm.kodebanpt',
                    'bp.namabanpt'
                )
                ->where('bm.is_active', 'Y')
                ->orderBy('bm.kodebanpt')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $edisi,
                'count' => $edisi->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get edisi by periode', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar edisi',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get units untuk periode dan edisi tertentu
     */
    public function getUnitsByPeriodeAndEdisi(string $periodebanpt, string $kodebanpt)
    {
        try {
            $units = DB::connection('legacy')
                ->table('mutu.ms_unit as u')
                ->select('u.kodeunit', 'u.namaunit', 'u.program')
                ->where('u.periodebanpt', $periodebanpt)
                ->where('u.kodebanpt', $kodebanpt)
                ->orderBy('u.namaunit')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $units,
                'count' => $units->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get units', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar unit',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get butir untuk edisi tertentu
     */
    public function getButirByEdisi(string $kodebanpt)
    {
        try {
            $butir = DB::connection('legacy')
                ->table('mutu.bp_butirbanpt')
                ->select('nobutir', 'butirbanpt')
                ->where('kodebanpt', $kodebanpt)
                ->orderBy('nourut')
                ->orderBy('nobutir')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $butir,
                'count' => $butir->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get butir by edisi', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar butir',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get status pengisian untuk unit tertentu
     */
    public function getStatusPengisian(string $periodebanpt, string $kodeunit, string $kodebanpt)
    {
        try {
            // Get all butir for this edisi
            $allButir = DB::connection('legacy')
                ->table('mutu.bp_butirbanpt')
                ->select('nobutir')
                ->where('kodebanpt', $kodebanpt)
                ->orderBy('nourut')
                ->orderBy('nobutir')
                ->get()
                ->pluck('nobutir')
                ->toArray();

            // Get data yang sudah ada
            $existingData = BorangData::where('periodebanpt', $periodebanpt)
                ->where('kodeunit', $kodeunit)
                ->where('kodebanpt', $kodebanpt)
                ->get();

            // Get mapping columns untuk setiap butir
            $mappingColumns = DB::connection('legacy')
                ->table('mutu.borang_mapping_columns')
                ->where('kodebanpt', $kodebanpt)
                ->get()
                ->groupBy('nobutir');

            // Determine status untuk setiap butir
            $status = [];
            foreach ($allButir as $nobutir) {
                $data = $existingData->firstWhere('nobutir', $nobutir);
                $columns = $mappingColumns->get($nobutir, collect());

                if (!$data) {
                    // Belum ada data
                    $status[$nobutir] = 'empty';
                } else {
                    // Check apakah semua kolom terisi
                    $allFilled = true;
                    foreach ($columns as $column) {
                        $columnKey = "c{$column->column_number}";
                        if (empty($data->$columnKey)) {
                            $allFilled = false;
                            break;
                        }
                    }

                    $status[$nobutir] = $allFilled ? 'filled' : 'partial';
                }
            }

            return response()->json([
                'success' => true,
                'data' => $status,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get status pengisian', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status pengisian',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get next butir untuk navigasi
     */
    public function getNextButir(string $kodebanpt, string $nobutir)
    {
        try {
            $butir = DB::connection('legacy')
                ->table('mutu.bp_butirbanpt')
                ->select('nobutir')
                ->where('kodebanpt', $kodebanpt)
                ->where('nourut', '>', DB::raw("(SELECT nourut FROM mutu.bp_butirbanpt WHERE kodebanpt = '$kodebanpt' AND nobutir = '$nobutir')"))
                ->orderBy('nourut')
                ->first();

            return response()->json([
                'success' => true,
                'data' => $butir,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get next butir', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil butir berikutnya',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get previous butir untuk navigasi
     */
    public function getPrevButir(string $kodebanpt, string $nobutir)
    {
        try {
            $butir = DB::connection('legacy')
                ->table('mutu.bp_butirbanpt')
                ->select('nobutir')
                ->where('kodebanpt', $kodebanpt)
                ->where('nourut', '<', DB::raw("(SELECT nourut FROM mutu.bp_butirbanpt WHERE kodebanpt = '$kodebanpt' AND nobutir = '$nobutir')"))
                ->orderBy('nourut', 'desc')
                ->first();

            return response()->json([
                'success' => true,
                'data' => $butir,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get prev butir', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil butir sebelumnya',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get daftar error dari sync log
     */
    public function getErrors(Request $request)
    {
        try {
            $errors = BorangSyncLog::where('status', 'failed')
                ->orderBy('created_at', 'desc')
                ->limit(100)
                ->get()
                ->map(function ($log) {
                    return [
                        'id' => $log->id,
                        'borang_name' => "{$log->kodebanpt} - {$log->nobutir}",
                        'error_message' => $log->error_message ?? 'Unknown error',
                        'created_at' => $log->created_at->format('Y-m-d H:i:s'),
                        'periodebanpt' => $log->periodebanpt,
                        'kodeunit' => $log->kodeunit,
                        'kodebanpt' => $log->kodebanpt,
                        'nobutir' => $log->nobutir,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $errors,
                'count' => $errors->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get errors', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar error',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get edisi untuk periode tertentu (dari setting borang UI)
     */
    public function getEditionsByPeriode(string $periodebanpt)
    {
        try {
            // Get distinct kodebanpt from bp_settingborang_ui for this periode
            // Join with bp_banpt to get namabanpt
            $editions = DB::connection('legacy')
                ->table('mutu.bp_settingborang_ui as s')
                ->join('mutu.bp_banpt as b', 's.kodebanpt', '=', 'b.kodebanpt')
                ->select('s.kodebanpt', 'b.namabanpt')
                ->where('s.periodebanpt', $periodebanpt)
                ->distinct()
                ->orderBy('s.kodebanpt')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $editions,
                'count' => $editions->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get editions by periode', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar edisi',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get list pengisian untuk periode dan edisi
     */
    public function getListPengisian(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodebanpt' => 'required|string|max:7',
            ]);

            // Get units from bp_settingborang_ui with join to ms_unit and bp_banpt
            $units = DB::connection('legacy')
                ->table('mutu.bp_settingborang_ui as s')
                ->join('mutu.ms_unit as u', 's.kodeunit', '=', 'u.kodeunit')
                ->join('mutu.bp_banpt as b', 's.kodebanpt', '=', 'b.kodebanpt')
                ->select('u.kodeunit', 'u.namaunit', 'u.program', 'b.namabanpt')
                ->where('s.periodebanpt', $validated['periodebanpt'])
                ->where('s.kodebanpt', $validated['kodebanpt'])
                ->orderBy('u.namaunit')
                ->get();

            // Get all butir for this edition
            $butirList = DB::connection('legacy')
                ->table('mutu.bp_butirbanpt')
                ->select('nobutir')
                ->where('kodebanpt', $validated['kodebanpt'])
                ->orderBy('nourut')
                ->get()
                ->pluck('nobutir');

            // Get existing data for all units
            $existingData = BorangData::where('periodebanpt', $validated['periodebanpt'])
                ->where('kodebanpt', $validated['kodebanpt'])
                ->get()
                ->groupBy('kodeunit');

            // Prepare result with status
            $result = $units->map(function ($unit) use ($butirList, $existingData) {
                $unitData = $existingData->get($unit->kodeunit, collect());

                $filledCount = 0;
                $totalCount = $butirList->count();

                foreach ($butirList as $nobutir) {
                    $data = $unitData->firstWhere('nobutir', $nobutir);
                    if ($data && $data->hasData()) {
                        $filledCount++;
                    }
                }

                return [
                    'kodeunit' => $unit->kodeunit,
                    'namaunit' => $unit->namaunit,
                    'program' => $unit->program,
                    'namabanpt' => $unit->namabanpt,
                    'filled_count' => $filledCount,
                    'total_count' => $totalCount,
                    'percentage' => $totalCount > 0 ? round(($filledCount / $totalCount) * 100, 1) : 0,
                    'status' => $filledCount === 0 ? 'empty' : ($filledCount === $totalCount ? 'filled' : 'partial'),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $result,
                'count' => $result->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get list pengisian', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar pengisian',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Validate borang - check if all butir are filled
     */
    public function validateBorang(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'required|string|max:10',
                'kodebanpt' => 'required|string|max:7',
            ]);

            // Get all butir for this edition from bp_butirbanpt
            $allButir = DB::connection('legacy')
                ->table('mutu.bp_butirbanpt')
                ->select('nobutir', 'butirbanpt')
                ->where('kodebanpt', $validated['kodebanpt'])
                ->orderBy('nourut')
                ->get();

            // Get all mappings for this edition
            $mappings = BorangMapping::where('kodebanpt', $validated['kodebanpt'])
                ->where('is_active', 'Y')
                ->get()
                ->keyBy('nobutir');

            // Get filled butir data
            $filledButir = BorangData::where('periodebanpt', $validated['periodebanpt'])
                ->where('kodeunit', $validated['kodeunit'])
                ->where('kodebanpt', $validated['kodebanpt'])
                ->get()
                ->keyBy('nobutir');

            // Get all mapping columns for this edition
            $mappingColumns = DB::connection('legacy')
                ->table('mutu.borang_mapping_columns')
                ->where('kodebanpt', $validated['kodebanpt'])
                ->where('is_active', 'Y')
                ->get()
                ->groupBy('nobutir');

            // Check missing and incomplete butir
            $missingButir = [];
            $incompleteButir = [];

            foreach ($allButir as $butir) {
                $mapping = $mappings->get($butir->nobutir);

                // Skip if no mapping (butir tidak perlu diisi)
                if (!$mapping) {
                    continue;
                }

                // Skip if tipejwbn is NA (No Answer)
                if ($mapping->tipejwbn === 'NA') {
                    continue;
                }

                $data = $filledButir->get($butir->nobutir);
                $columns = $mappingColumns->get($butir->nobutir, collect());

                if (!$data) {
                    // Butir belum ada data sama sekali
                    $missingButir[] = [
                        'nobutir' => $butir->nobutir,
                        'butirbanpt' => $butir->butirbanpt,
                    ];
                } else {
                    // Check if all required columns are filled
                    $missingColumns = [];

                    foreach ($columns as $column) {
                        // Skip if column is pulled (auto-filled from query)
                        if ($column->is_pulled === 'Y') {
                            continue;
                        }

                        $columnKey = "c{$column->column_number}";

                        // Check if column is empty
                        if (empty($data->$columnKey)) {
                            $missingColumns[] = $column->label;
                        }
                    }

                    // If there are missing columns, add to incomplete list
                    if (!empty($missingColumns)) {
                        $incompleteButir[] = [
                            'nobutir' => $butir->nobutir,
                            'butirbanpt' => $butir->butirbanpt,
                            'missing_columns' => $missingColumns,
                        ];
                    }
                }
            }

            // Calculate total butir that need to be filled (exclude NA and unmapped)
            $totalButirToFill = $allButir->filter(function ($butir) use ($mappings) {
                $mapping = $mappings->get($butir->nobutir);
                return $mapping && $mapping->tipejwbn !== 'NA';
            })->count();

            // Calculate filled butir (has data and complete)
            $filledButirCount = $totalButirToFill - count($missingButir) - count($incompleteButir);

            $isValid = empty($missingButir) && empty($incompleteButir);

            return response()->json([
                'success' => true,
                'data' => [
                    'valid' => $isValid,
                    'total_butir' => $totalButirToFill,
                    'filled_butir' => $filledButirCount,
                    'missing_butir' => $missingButir,
                    'incomplete_butir' => $incompleteButir,
                    'completion_percentage' => $totalButirToFill > 0
                        ? round(($filledButirCount / $totalButirToFill) * 100, 1)
                        : 0,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to validate borang', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memvalidasi borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Lock borang - prevent further editing
     */
    public function lockBorang(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'required|string|max:10',
                'kodebanpt' => 'required|string|max:7',
            ]);

            // First validate if borang is complete
            $validationRequest = new Request($validated);
            $validationResponse = $this->validateBorang($validationRequest);
            $validationData = json_decode($validationResponse->getContent(), true);

            if (!$validationData['data']['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Borang belum lengkap, tidak bisa di-lock',
                    'validation' => $validationData['data'],
                ], 400);
            }

            // Update all data to locked
            $updated = BorangData::where('periodebanpt', $validated['periodebanpt'])
                ->where('kodeunit', $validated['kodeunit'])
                ->where('kodebanpt', $validated['kodebanpt'])
                ->update([
                    'is_locked' => true,
                    'locked_at' => now(),
                    'locked_by' => auth()->user()->id ?? 'system',
                ]);

            // Log the lock action
            BorangSyncLog::create([
                'periodebanpt' => $validated['periodebanpt'],
                'kodeunit' => $validated['kodeunit'],
                'kodebanpt' => $validated['kodebanpt'],
                'sync_type' => 'lock',
                'status' => 'success',
                'total_records' => $updated,
                'synced_records' => $updated,
                'triggered_by' => auth()->user()->id ?? 'system',
                'triggered_from' => 'API',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Borang berhasil di-lock',
                'locked_count' => $updated,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to lock borang', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal lock borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Unlock borang - allow editing again
     */
    public function unlockBorang(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'required|string|max:10',
                'kodebanpt' => 'required|string|max:7',
            ]);

            // Update all data to unlocked
            $updated = BorangData::where('periodebanpt', $validated['periodebanpt'])
                ->where('kodeunit', $validated['kodeunit'])
                ->where('kodebanpt', $validated['kodebanpt'])
                ->update([
                    'is_locked' => false,
                    'locked_at' => null,
                    'locked_by' => null,
                ]);

            // Log the unlock action
            BorangSyncLog::create([
                'periodebanpt' => $validated['periodebanpt'],
                'kodeunit' => $validated['kodeunit'],
                'kodebanpt' => $validated['kodebanpt'],
                'sync_type' => 'unlock',
                'status' => 'success',
                'total_records' => $updated,
                'synced_records' => $updated,
                'triggered_by' => auth()->user()->id ?? 'system',
                'triggered_from' => 'API',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Borang berhasil di-unlock',
                'unlocked_count' => $updated,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to unlock borang', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal unlock borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get lock status for borang
     */
    public function getLockStatus(string $periodebanpt, string $kodeunit, string $kodebanpt)
    {
        try {
            // Check if any data is locked
            $lockedData = BorangData::where('periodebanpt', $periodebanpt)
                ->where('kodeunit', $kodeunit)
                ->where('kodebanpt', $kodebanpt)
                ->where('is_locked', true)
                ->first();

            $isLocked = $lockedData !== null;

            return response()->json([
                'success' => true,
                'data' => [
                    'is_locked' => $isLocked,
                    'locked_at' => $lockedData?->locked_at,
                    'locked_by' => $lockedData?->locked_by,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get lock status', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status lock',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
