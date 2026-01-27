<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuRekaphasilquesioner;
use App\Models\QuPeriodeakad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class QuRekaphasilquesionerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = [
                'idperiode' => $request->input('idperiode'),
                'kodeunit' => $request->input('kodeunit'),
                'kelas' => $request->input('kelas'),
                'search' => $request->input('search'),
            ];

            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);
            $sortBy = $request->input('sort_by', 'nipdosen');
            $sortDir = $request->input('sort_dir', 'asc');

            $result = QuRekaphasilquesioner::getFilteredData($filters, $page, $perPage, $sortBy, $sortDir);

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
            // Get unit dengan hierarki nested set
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

            // Set execution time limit untuk proses yang lama
            set_time_limit(300); // 5 menit

            $result = QuRekaphasilquesioner::tarikHasilKue(
                $request->idperiode,
                $request->kodeunit
            );

            $message = "Berhasil menarik data IKMKD. " .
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

    public function getDetail(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'idperiode' => 'required',
                'thnkurikulum' => 'required',
                'kodeunit' => 'required',
                'kodemk' => 'required',
                'kelasmk' => 'required',
                'nipdosen' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap',
                ], 422);
            }

            // Get detail hasil kuesioner per mahasiswa
            $details = DB::connection('simmutu')
                ->table('mutu.qu_hasilquesioner as h')
                ->leftJoin('mutu.qu_soalquesioner as s', 's.idsoal', '=', 'h.idsoal')
                ->select('h.*', 's.soal')
                ->where('h.idperiode', $request->idperiode)
                ->where('h.thnkurikulum', $request->thnkurikulum)
                ->where('h.kodeunit', $request->kodeunit)
                ->where('h.kodemk', $request->kodemk)
                ->where('h.kelasmk', $request->kelasmk)
                ->where('h.nipdosen', $request->nipdosen)
                ->orderBy('h.nim')
                ->orderBy('h.idsoal')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $details,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail: ' . $e->getMessage(),
            ], 500);
        }
    }
}

