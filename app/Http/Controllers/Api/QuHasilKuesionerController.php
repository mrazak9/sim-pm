<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuHasilKuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class QuHasilKuesionerController extends Controller
{
    /**
     * Get list kuesioner dengan filter
     */
    public function index(Request $request)
    {
        try {
            $filters = [
                'kodegroup' => $request->input('kodegroup'),
                'periodequisioner' => $request->input('periodequisioner'),
                'kodeunit' => $request->input('kodeunit'),
                'search' => $request->input('search'),
            ];

            // Log filters for debugging
            Log::info('QuHasilKuesioner filters:', $filters);

            $data = QuHasilKuesioner::getAksesKuesioner($filters);

            // Log result count
            Log::info('QuHasilKuesioner result count:', ['count' => count($data)]);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('QuHasilKuesioner error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get detail hasil kuesioner per pertanyaan
     */
    public function getDetail(Request $request)
    {
        try {
            $kodequisioner = $request->input('kodequisioner');
            $kodegroup = $request->input('kodegroup');
            $periodequisioner = $request->input('periodequisioner');
            $kodeunit = $request->input('kodeunit', null); // Optional, default null

            // Validasi parameter wajib (kodeunit optional)
            if (empty($kodequisioner) || empty($kodegroup) || empty($periodequisioner)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap (kodequisioner, kodegroup, periodequisioner wajib diisi)',
                    'debug' => [
                        'kodequisioner' => $kodequisioner,
                        'kodegroup' => $kodegroup,
                        'periodequisioner' => $periodequisioner,
                        'kodeunit' => $kodeunit,
                    ]
                ], 400);
            }

            $hasil = QuHasilKuesioner::getHasilKuesioner(
                $kodequisioner,
                $kodegroup,
                $periodequisioner,
                $kodeunit
            );

            return response()->json([
                'success' => true,
                'data' => $hasil,
            ]);
        } catch (\Exception $e) {
            Log::error('QuHasilKuesioner getDetail error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get saran responden
     */
    public function getSaran(Request $request)
    {
        try {
            $kodequisioner = $request->input('kodequisioner');
            $kodegroup = $request->input('kodegroup');
            $periodequisioner = $request->input('periodequisioner');
            $kodeunit = $request->input('kodeunit', null); // Optional, default null

            // Validasi parameter wajib (kodeunit optional)
            if (empty($kodequisioner) || empty($kodegroup) || empty($periodequisioner)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap (kodequisioner, kodegroup, periodequisioner wajib diisi)',
                    'debug' => [
                        'kodequisioner' => $kodequisioner,
                        'kodegroup' => $kodegroup,
                        'periodequisioner' => $periodequisioner,
                        'kodeunit' => $kodeunit,
                    ]
                ], 400);
            }

            $saran = QuHasilKuesioner::getSaranRekap(
                $kodequisioner,
                $kodegroup,
                $periodequisioner,
                $kodeunit
            );

            return response()->json([
                'success' => true,
                'data' => $saran,
            ]);
        } catch (\Exception $e) {
            Log::error('QuHasilKuesioner getSaran error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil saran: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get filter options
     */
    public function getFilterOptions()
    {
        try {
            $periode = QuHasilKuesioner::getPeriodeList();
            $group = QuHasilKuesioner::getGroupList();
            $unit = QuHasilKuesioner::getUnitList();

            return response()->json([
                'success' => true,
                'data' => [
                    'periode' => $periode,
                    'group' => $group,
                    'unit' => $unit,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil filter options: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Debug endpoint - test queries step by step
     */
    public function debug(Request $request)
    {
        $results = [];

        try {
            // Test 1: Check qu_periodedetail
            $results['test1_periodedetail'] = \DB::connection('simmutu')
                ->table('mutu.qu_periodedetail')
                ->limit(5)
                ->get();

            // Test 2: Check qu_quisioner
            $results['test2_quisioner'] = \DB::connection('simmutu')
                ->table('mutu.qu_quisioner')
                ->limit(5)
                ->get();

            // Test 3: Check qu_resultrespondendetail structure
            $results['test3_resultrespondendetail'] = \DB::connection('simmutu')
                ->table('mutu.qu_resultrespondendetail')
                ->limit(5)
                ->get();

            // Test 4: Join periodedetail + quisioner
            $results['test4_join'] = \DB::connection('simmutu')
                ->table('mutu.qu_periodedetail as pd')
                ->join('mutu.qu_quisioner as k', 'pd.kodequisioner', '=', 'k.kodequisioner')
                ->select('k.kodequisioner', 'k.namaquisioner', 'pd.periodequisioner')
                ->limit(5)
                ->get();

            // Test 5: Count responden
            if ($request->has('kodequisioner') && $request->has('periodequisioner')) {
                $results['test5_count'] = \DB::connection('simmutu')
                    ->table('mutu.qu_resultrespondendetail')
                    ->where('kodequisioner', $request->input('kodequisioner'))
                    ->where('periodequisioner', $request->input('periodequisioner'))
                    ->count();
            }

            return response()->json([
                'success' => true,
                'data' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'partial_results' => $results,
            ], 500);
        }
    }
}

