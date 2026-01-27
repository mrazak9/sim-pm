<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BpBanpt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BpBanptController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');

            $result = BpBanpt::getPagerData($page, $perPage, $search);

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

    public function show($kodebanpt)
    {
        try {
            $banpt = BpBanpt::find($kodebanpt);

            if (!$banpt) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $banpt,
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
                'kodebanpt' => 'required|string|max:10|unique:simmutu.mutu.bp_banpt,kodebanpt',
                'namabanpt' => 'required|string|max:100',
                'edisi' => 'required|date',
                'program' => 'nullable|string|max:50',
                'kodelevel' => 'nullable|integer',
                'kodejenisbuku' => 'nullable|string|max:2',
                'jenisedisi' => 'nullable|string|max:1',
                'isaktif' => 'required|string|max:1|in:Y,N',
                'keterangan' => 'nullable|string',
            ], [
                'kodebanpt.required' => 'Kode BANPT harus diisi',
                'kodebanpt.unique' => 'Kode BANPT sudah digunakan',
                'namabanpt.required' => 'Nama BANPT harus diisi',
                'edisi.required' => 'Edisi harus diisi',
                'edisi.date' => 'Format edisi tidak valid',
                'isaktif.required' => 'Status aktif harus diisi',
                'isaktif.in' => 'Status aktif harus Y atau N',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $banpt = BpBanpt::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
                'data' => $banpt,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $kodebanpt)
    {
        try {
            $banpt = BpBanpt::find($kodebanpt);

            if (!$banpt) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'namabanpt' => 'required|string|max:100',
                'edisi' => 'required|date',
                'program' => 'nullable|string|max:50',
                'kodelevel' => 'nullable|integer',
                'kodejenisbuku' => 'nullable|string|max:2',
                'jenisedisi' => 'nullable|string|max:1',
                'isaktif' => 'required|string|max:1|in:Y,N',
                'keterangan' => 'nullable|string',
            ], [
                'namabanpt.required' => 'Nama BANPT harus diisi',
                'edisi.required' => 'Edisi harus diisi',
                'edisi.date' => 'Format edisi tidak valid',
                'isaktif.required' => 'Status aktif harus diisi',
                'isaktif.in' => 'Status aktif harus Y atau N',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $banpt->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
                'data' => $banpt,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($kodebanpt)
    {
        try {
            $banpt = BpBanpt::find($kodebanpt);

            if (!$banpt) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $banpt->delete();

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

    public function getLevelAkses()
    {
        try {
            $data = \App\Models\BpLevelakses::orderBy('kodelevel')->get();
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

    public function getJenisBuku()
    {
        try {
            $data = \App\Models\BpJenisbuku::orderBy('kodejenisbuku')->get();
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

