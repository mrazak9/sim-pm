<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BpSethakakses;
use Illuminate\Http\Request;

class BpSethakaksesController extends Controller
{
    public function index(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt', '');

            // If no periode provided, get last active periode
            if (empty($periodebanpt)) {
                $lastPeriode = BpSethakakses::getLastPeriodeBANPT();
                $periodebanpt = $lastPeriode ? $lastPeriode->kodebanpt : '';
            }

            $hakAkses = BpSethakakses::getHakAkses($periodebanpt);

            return response()->json([
                'success' => true,
                'data' => $hakAkses,
                'current_periode' => $periodebanpt,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function save(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');

            if (empty($periodebanpt)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode harus dipilih',
                ], 422);
            }

            $data = [
                'pengisi' => $request->input('pengisi', []),
                'finalisasi' => $request->input('finalisasi', []),
                'validasi' => $request->input('validasi', []),
            ];

            BpSethakakses::saveHakAkses($periodebanpt, $data);

            return response()->json([
                'success' => true,
                'message' => 'Setting hak akses berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getPeriodeList()
    {
        try {
            $data = BpSethakakses::getPeriodeList();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getJenisBukuList()
    {
        try {
            $data = BpSethakakses::getJenisBukuList();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getRoleList()
    {
        try {
            $data = BpSethakakses::getRoleGate();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }
}
