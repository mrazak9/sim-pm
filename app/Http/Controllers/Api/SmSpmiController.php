<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmSpmi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class SmSpmiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');

            $result = SmSpmi::getPagerData($page, $perPage, $search);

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
                'kodespmi' => 'required|string|max:50',
                'namaspmi' => 'required|string|max:255',
                'kodebanpt' => 'required|string',
                'isaktif' => 'required|string|max:1|in:Y,N',
            ], [
                'kodespmi.required' => 'Kode SPMI harus diisi',
                'namaspmi.required' => 'Nama SPMI harus diisi',
                'kodebanpt.required' => 'Edisi akreditasi harus dipilih',
                'isaktif.required' => 'Status aktif harus dipilih',
                'isaktif.in' => 'Status aktif harus Y atau N',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $exists = DB::connection('simmutu')
                ->table('mutu.sm_spmi')
                ->where('kodespmi', $request->kodespmi)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode SPMI sudah digunakan',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.sm_spmi')
                ->insert([
                    'kodespmi' => $request->kodespmi,
                    'namaspmi' => $request->namaspmi,
                    'kodebanpt' => $request->kodebanpt,
                    'isaktif' => $request->isaktif,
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

    public function show($kodespmi)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.sm_spmi')
                ->where('kodespmi', $kodespmi)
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

    public function update(Request $request, $kodespmi)
    {
        try {
            $validator = Validator::make($request->all(), [
                'namaspmi' => 'required|string|max:255',
                'kodebanpt' => 'required|string',
                'isaktif' => 'required|string|max:1|in:Y,N',
            ], [
                'namaspmi.required' => 'Nama SPMI harus diisi',
                'kodebanpt.required' => 'Edisi akreditasi harus dipilih',
                'isaktif.required' => 'Status aktif harus dipilih',
                'isaktif.in' => 'Status aktif harus Y atau N',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = DB::connection('simmutu')
                ->table('mutu.sm_spmi')
                ->where('kodespmi', $kodespmi)
                ->update([
                    'namaspmi' => $request->namaspmi,
                    'kodebanpt' => $request->kodebanpt,
                    'isaktif' => $request->isaktif,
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

    public function destroy($kodespmi)
    {
        try {
            $deleted = DB::connection('simmutu')
                ->table('mutu.sm_spmi')
                ->where('kodespmi', $kodespmi)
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

    public function getBanptList()
    {
        try {
            $data = SmSpmi::getBanptList();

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

