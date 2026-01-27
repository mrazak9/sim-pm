<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuRekaphasilquesionerelearning;
use App\Models\QuPeriodeakad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class QuRekaphasilquesionerelearningController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = [
                'idperiode' => $request->input('idperiode'),
                'kodeunit' => $request->input('kodeunit'),
                'search' => $request->input('search'),
            ];

            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);
            $sortBy = $request->input('sort_by', 'nipdosen');
            $sortDir = $request->input('sort_dir', 'asc');

            $result = QuRekaphasilquesionerelearning::getFilteredData($filters, $page, $perPage, $sortBy, $sortDir);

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

    public function getUnitList()
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.ms_unit')
                ->select('kodeunit', 'namaunit', 'level', 'infoleft', 'inforight')
                ->orderBy('infoleft')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data unit: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function tarikData(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'idperiode' => 'required|string',
                'kodeunit' => 'required|string',
            ], [
                'idperiode.required' => 'Periode harus dipilih',
                'kodeunit.required' => 'Unit harus dipilih',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            set_time_limit(300);

            $result = QuRekaphasilquesionerelearning::tarikHasilElearning(
                $request->idperiode,
                $request->kodeunit
            );

            $message = "Berhasil menarik data E-Learning. " .
                "{$result['inserted']} rekap ditambahkan, " .
                "{$result['detail_inserted']} detail ditambahkan. " .
                "Data lama dihapus: {$result['deleted_rekap']} rekap, {$result['deleted_detail']} detail.";

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

