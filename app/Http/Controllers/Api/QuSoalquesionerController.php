<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuSoalquesioner;
use App\Models\QuPeriodeakad;
use App\Models\QuJenisSoalAkad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuSoalquesionerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = [
                'idperiode' => $request->input('idperiode'),
                'idjenissoal' => $request->input('idjenissoal'),
                'search' => $request->input('search'),
            ];

            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);
            $sortBy = $request->input('sort_by', 'idsoal');
            $sortDir = $request->input('sort_dir', 'desc');

            $result = QuSoalquesioner::getFilteredData($filters, $page, $perPage, $sortBy, $sortDir);

            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => [
                    'total' => $result['total'],
                    'per_page' => $result['per_page'],
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($idsoal)
    {
        try {
            $data = QuSoalquesioner::with(['periode', 'jenisSoal'])->find($idsoal);

            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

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

    public function getPeriodeList()
    {
        try {
            $data = QuPeriodeakad::getAllData();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data periode: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getJenisSoalList()
    {
        try {
            $data = QuJenisSoalAkad::getAllData();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data jenis soal: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function tarikData(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'idperiode' => 'required|string',
                'idjenissoal' => 'nullable|string',
            ], [
                'idperiode.required' => 'Periode harus dipilih',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $result = QuSoalquesioner::tarikSoalKue(
                $request->idperiode,
                $request->idjenissoal
            );

            $message = "Berhasil menarik data. {$result['inserted']} data baru ditambahkan, {$result['updated']} data diperbarui dari total {$result['total']} data.";

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menarik data: ' . $e->getMessage(),
            ], 500);
        }
    }
}
