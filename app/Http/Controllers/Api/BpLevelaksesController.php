<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BpLevelakses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BpLevelaksesController extends Controller
{
    public function index(Request $request)
    {
        try {
            $orderBy = $request->input('order_by', 'kodelevel');
            $orderDir = $request->input('order_dir', 'asc');
            $search = $request->input('search', '');

            $query = BpLevelakses::query();

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('kodelevel', 'like', "%{$search}%")
                        ->orWhere('namalevelakses', 'like', "%{$search}%");
                });
            }

            $data = $query->orderBy($orderBy, $orderDir)->get();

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

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kodelevel' => 'required|string|max:5|unique:simmutu.bp_levelakses,kodelevel',
                'namalevelakses' => 'required|string|max:100',
            ], [
                'kodelevel.required' => 'Kode level harus diisi',
                'kodelevel.max' => 'Kode level maksimal 5 karakter',
                'kodelevel.unique' => 'Kode level sudah digunakan',
                'namalevelakses.required' => 'Nama level akses harus diisi',
                'namalevelakses.max' => 'Nama level akses maksimal 100 karakter',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $levelakses = BpLevelakses::insertInPlace($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
                'data' => $levelakses,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($kodelevel)
    {
        try {
            $levelakses = BpLevelakses::find($kodelevel);

            if (!$levelakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $levelakses,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $kodelevel)
    {
        try {
            $levelakses = BpLevelakses::find($kodelevel);

            if (!$levelakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'namalevelakses' => 'required|string|max:100',
            ], [
                'namalevelakses.required' => 'Nama level akses harus diisi',
                'namalevelakses.max' => 'Nama level akses maksimal 100 karakter',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = BpLevelakses::updateInPlace($kodelevel, $request->only('namalevelakses'));

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
                'data' => $updated,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($kodelevel)
    {
        try {
            $levelakses = BpLevelakses::find($kodelevel);

            if (!$levelakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $levelakses->delete();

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

    public function all()
    {
        try {
            $data = BpLevelakses::getListData();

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

