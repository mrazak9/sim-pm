<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MsEvaluasidiri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MsEvaluasidiriController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');
            $kodebanpt = $request->input('kodebanpt');

            if (!$kodebanpt) {
                $kodebanpt = MsEvaluasidiri::getLastEdisiEvaluasiDiri();
            }

            $result = MsEvaluasidiri::getPagerData($page, $perPage, $search, $kodebanpt);

            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => [
                    'total' => $result['total'],
                    'per_page' => $result['per_page'],
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                ],
                'current_kodebanpt' => $kodebanpt,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kodekomp' => 'required|string',
                'kodebanpt' => 'required|string',
                'namakomponen' => 'required|string',
                'level' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Check duplicate
            $exists = DB::connection('simmutu')
                ->table('mutu.ms_evaluasidiri')
                ->where('kodekomp', $request->kodekomp)
                ->where('kodebanpt', $request->kodebanpt)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode komponen sudah ada untuk edisi ini',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.ms_evaluasidiri')
                ->insert([
                    'kodekomp' => $request->kodekomp,
                    'kodebanpt' => $request->kodebanpt,
                    'parentkodekomp' => $request->parentkodekomp,
                    'namakomponen' => $request->namakomponen,
                    'note' => $request->note,
                    'level' => $request->level,
                    'isaktif' => $request->isaktif ?? '1',
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($kodekomp, $kodebanpt)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.ms_evaluasidiri')
                ->where('kodekomp', $kodekomp)
                ->where('kodebanpt', $kodebanpt)
                ->first();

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

    public function update(Request $request, $kodekomp, $kodebanpt)
    {
        try {
            $validator = Validator::make($request->all(), [
                'namakomponen' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = DB::connection('simmutu')
                ->table('mutu.ms_evaluasidiri')
                ->where('kodekomp', $kodekomp)
                ->where('kodebanpt', $kodebanpt)
                ->update([
                    'namakomponen' => $request->namakomponen,
                    'note' => $request->note,
                    'isaktif' => $request->isaktif ?? '1',
                ]);

            if (!$updated) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $deleted = DB::connection('simmutu')
                ->table('mutu.ms_evaluasidiri')
                ->where('kodekomp', $request->kodekomp)
                ->where('kodebanpt', $request->kodebanpt)
                ->delete();

            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getEdisiList()
    {
        try {
            $data = MsEvaluasidiri::getEdisiList();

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

