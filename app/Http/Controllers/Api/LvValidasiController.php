<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LvValidasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LvValidasiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');

            $result = LvValidasi::getPagerData($page, $perPage, $search);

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

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kodevalidasi' => 'required|string|max:3',
                'namavalidasi' => 'required|string|max:30',
                'color' => 'nullable|string|max:10',
                'status' => 'required|string|max:1|in:Y,N',
                'kodeakses' => 'required|string|max:1|in:P,F,V',
                'keterangan' => 'nullable|string|max:255',
            ], [
                'kodevalidasi.required' => 'Kode validasi harus diisi',
                'kodevalidasi.max' => 'Kode validasi maksimal 3 karakter',
                'namavalidasi.required' => 'Nama validasi harus diisi',
                'namavalidasi.max' => 'Nama validasi maksimal 30 karakter',
                'status.required' => 'Status harus dipilih',
                'status.in' => 'Status harus Y atau N',
                'kodeakses.required' => 'Hak akses harus dipilih',
                'kodeakses.in' => 'Hak akses harus P, F, atau V',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $exists = DB::connection('simmutu')
                ->table('mutu.lv_validasi')
                ->where('kodevalidasi', $request->kodevalidasi)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode validasi sudah digunakan',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.lv_validasi')
                ->insert([
                    'kodevalidasi' => $request->kodevalidasi,
                    'namavalidasi' => $request->namavalidasi,
                    'color' => $request->color ?? 'CCCCCC',
                    'status' => $request->status,
                    'kodeakses' => $request->kodeakses,
                    'keterangan' => $request->keterangan,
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

    public function show($kodevalidasi)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.lv_validasi')
                ->where('kodevalidasi', $kodevalidasi)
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

    public function update(Request $request, $kodevalidasi)
    {
        try {
            $validator = Validator::make($request->all(), [
                'namavalidasi' => 'required|string|max:30',
                'color' => 'nullable|string|max:10',
                'status' => 'required|string|max:1|in:Y,N',
                'kodeakses' => 'required|string|max:1|in:P,F,V',
                'keterangan' => 'nullable|string|max:255',
            ], [
                'namavalidasi.required' => 'Nama validasi harus diisi',
                'namavalidasi.max' => 'Nama validasi maksimal 30 karakter',
                'status.required' => 'Status harus dipilih',
                'status.in' => 'Status harus Y atau N',
                'kodeakses.required' => 'Hak akses harus dipilih',
                'kodeakses.in' => 'Hak akses harus P, F, atau V',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = DB::connection('simmutu')
                ->table('mutu.lv_validasi')
                ->where('kodevalidasi', $kodevalidasi)
                ->update([
                    'namavalidasi' => $request->namavalidasi,
                    'color' => $request->color ?? 'CCCCCC',
                    'status' => $request->status,
                    'kodeakses' => $request->kodeakses,
                    'keterangan' => $request->keterangan,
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

    public function destroy($kodevalidasi)
    {
        try {
            $deleted = DB::connection('simmutu')
                ->table('mutu.lv_validasi')
                ->where('kodevalidasi', $kodevalidasi)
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
}

