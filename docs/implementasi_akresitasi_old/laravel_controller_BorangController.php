<?php

namespace App\Http\Controllers;

use App\Models\BorangMapping;
use App\Models\BorangData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * BorangController
 * 
 * Handles all operations for accreditation criteria filling (borang)
 * Manages display, storage, and retrieval of borang data
 */
class BorangController extends Controller
{
    /**
     * Display the form for a specific criteria
     * 
     * @param string $periodebanpt - Accreditation period
     * @param string $kodebanpt - Accreditation edition
     * @param string $kodeunit - Work unit code
     * @param string $nobutir - Criteria number
     * @return \Illuminate\View\View
     */
    public function show($periodebanpt, $kodebanpt, $kodeunit, $nobutir)
    {
        try {
            // Get mapping configuration
            $mapping = BorangMapping::where('kodebanpt', $kodebanpt)
                ->where('nobutir', $nobutir)
                ->firstOrFail();

            // Get existing data if any
            $data = BorangData::where('periodebanpt', $periodebanpt)
                ->where('kodeunit', $kodeunit)
                ->where('kodebanpt', $kodebanpt)
                ->where('nobutir', $nobutir)
                ->first();

            // Prepare view data
            $viewData = [
                'mapping' => $mapping,
                'data' => $data,
                'periodebanpt' => $periodebanpt,
                'kodebanpt' => $kodebanpt,
                'kodeunit' => $kodeunit,
                'nobutir' => $nobutir,
            ];

            // If data pulling is required, fetch from external database
            if ($mapping->requiresDataPulling()) {
                $viewData['pulledData'] = $this->pullData($mapping);
            }

            // Return appropriate view based on answer type
            return $this->renderByType($mapping, $viewData);
        } catch (\Exception $e) {
            Log::error('Error showing borang form', [
                'periodebanpt' => $periodebanpt,
                'kodebanpt' => $kodebanpt,
                'kodeunit' => $kodeunit,
                'nobutir' => $nobutir,
                'error' => $e->getMessage()
            ]);

            return response()->view('errors.404', [], 404);
        }
    }

    /**
     * Store/update borang data
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string',
                'kodeunit' => 'required|string',
                'kodebanpt' => 'required|string',
                'nobutir' => 'required|string',
                'data' => 'required|array',
            ]);

            // Prepare data for storage
            $dataToStore = [
                'periodebanpt' => $validated['periodebanpt'],
                'kodeunit' => $validated['kodeunit'],
                'kodebanpt' => $validated['kodebanpt'],
                'nobutir' => $validated['nobutir'],
            ];

            // Add data columns (c1-c20)
            foreach ($validated['data'] as $column => $value) {
                if (preg_match('/^c\d{1,2}$/', $column)) {
                    $dataToStore[$column] = $value;
                }
            }

            // Create or update record
            $borangData = BorangData::updateOrCreate(
                [
                    'periodebanpt' => $validated['periodebanpt'],
                    'kodeunit' => $validated['kodeunit'],
                    'kodebanpt' => $validated['kodebanpt'],
                    'nobutir' => $validated['nobutir'],
                ],
                $dataToStore
            );

            return response()->json([
                'success' => true,
                'message' => 'Data borang berhasil disimpan',
                'data' => $borangData,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error storing borang data', [
                'request' => $request->all(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data borang',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete borang data
     * 
     * @param string $periodebanpt
     * @param string $kodebanpt
     * @param string $kodeunit
     * @param string $nobutir
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($periodebanpt, $kodebanpt, $kodeunit, $nobutir)
    {
        try {
            $deleted = BorangData::where('periodebanpt', $periodebanpt)
                ->where('kodeunit', $kodeunit)
                ->where('kodebanpt', $kodebanpt)
                ->where('nobutir', $nobutir)
                ->delete();

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data borang berhasil dihapus',
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Data borang tidak ditemukan',
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error deleting borang data', [
                'periodebanpt' => $periodebanpt,
                'kodebanpt' => $kodebanpt,
                'kodeunit' => $kodeunit,
                'nobutir' => $nobutir,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data borang',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Pull data from external database based on mapping configuration
     * 
     * @param BorangMapping $mapping
     * @return array
     */
    private function pullData(BorangMapping $mapping): array
    {
        try {
            if (empty($mapping->source_query)) {
                return [];
            }

            // Execute query on external database connection
            $results = DB::connection('external')->select(
                DB::raw($mapping->source_query)
            );

            return $results;
        } catch (\Exception $e) {
            Log::error('Error pulling data from external database', [
                'mapping_id' => $mapping->id,
                'source_query' => $mapping->source_query,
                'error' => $e->getMessage()
            ]);

            return [];
        }
    }

    /**
     * Render view based on answer type
     * 
     * @param BorangMapping $mapping
     * @param array $viewData
     * @return \Illuminate\View\View
     */
    private function renderByType(BorangMapping $mapping, array $viewData)
    {
        switch ($mapping->tipejwbn) {
            case 'TB':  // TEXT BOX / TEXT AREA
                return view('borang.types.text_input', $viewData);

            case 'RB':  // RADIO BUTTON
                return view('borang.types.radio_button', $viewData);

            case 'IT':  // INPUT TABLE
                return view('borang.types.input_table', $viewData);

            case 'NA':  // NO ANSWER
                return view('borang.types.no_answer', $viewData);

            default:
                return view('borang.types.unknown', $viewData);
        }
    }

    /**
     * Get all borang data for a specific period and unit
     * 
     * @param string $periodebanpt
     * @param string $kodeunit
     * @return \Illuminate\Http\JsonResponse
     */
    public function getByPeriodAndUnit($periodebanpt, $kodeunit)
    {
        try {
            $data = BorangData::where('periodebanpt', $periodebanpt)
                ->where('kodeunit', $kodeunit)
                ->with('mapping')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving borang data', [
                'periodebanpt' => $periodebanpt,
                'kodeunit' => $kodeunit,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data borang',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Copy borang data from previous period
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function copyFromPreviousPeriod(Request $request)
    {
        try {
            $validated = $request->validate([
                'from_periode' => 'required|string',
                'to_periode' => 'required|string',
                'kodeunit' => 'required|string',
                'kodebanpt' => 'required|string',
            ]);

            // Get data from previous period
            $sourceData = BorangData::where('periodebanpt', $validated['from_periode'])
                ->where('kodeunit', $validated['kodeunit'])
                ->where('kodebanpt', $validated['kodebanpt'])
                ->get();

            $copied = 0;

            // Copy each record to new period
            foreach ($sourceData as $record) {
                BorangData::updateOrCreate(
                    [
                        'periodebanpt' => $validated['to_periode'],
                        'kodeunit' => $validated['kodeunit'],
                        'kodebanpt' => $validated['kodebanpt'],
                        'nobutir' => $record->nobutir,
                    ],
                    [
                        'c1' => $record->c1,
                        'c2' => $record->c2,
                        'c3' => $record->c3,
                        'c4' => $record->c4,
                        'c5' => $record->c5,
                        'c6' => $record->c6,
                        'c7' => $record->c7,
                        'c8' => $record->c8,
                        'c9' => $record->c9,
                        'c10' => $record->c10,
                        'c11' => $record->c11,
                        'c12' => $record->c12,
                        'c13' => $record->c13,
                        'c14' => $record->c14,
                        'c15' => $record->c15,
                        'c16' => $record->c16,
                        'c17' => $record->c17,
                        'c18' => $record->c18,
                        'c19' => $record->c19,
                        'c20' => $record->c20,
                    ]
                );
                $copied++;
            }

            return response()->json([
                'success' => true,
                'message' => "Berhasil menyalin {$copied} data borang dari periode sebelumnya",
                'copied_count' => $copied,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error copying borang data', [
                'request' => $request->all(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyalin data borang',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete all borang data for a specific period and unit
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteAll(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string',
                'kodeunit' => 'required|string',
                'kodebanpt' => 'required|string',
            ]);

            $deleted = BorangData::where('periodebanpt', $validated['periodebanpt'])
                ->where('kodeunit', $validated['kodeunit'])
                ->where('kodebanpt', $validated['kodebanpt'])
                ->delete();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$deleted} data borang",
                'deleted_count' => $deleted,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error deleting all borang data', [
                'request' => $request->all(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data borang',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
