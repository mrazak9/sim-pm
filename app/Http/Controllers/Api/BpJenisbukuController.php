<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BpJenisbuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BpJenisbukuController extends Controller
{
    public function index(Request $request)
    {
        try {
            $orderBy = $request->input('order_by', 'kodejenisbuku');
            $orderDir = $request->input('order_dir', 'asc');
            $search = $request->input('search', '');

            $query = BpJenisbuku::query();

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('kodejenisbuku', 'like', "%{$search}%")
                        ->orWhere('jenisbuku', 'like', "%{$search}%");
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
                'kodejenisbuku' => 'required|string|max:2|unique:simmutu.mutu.bp_jenisbuku,kodejenisbuku',
                'jenisbuku' => 'required|string|max:30',
            ], [
                'kodejenisbuku.required' => 'Kode jenis buku harus diisi',
                'kodejenisbuku.max' => 'Kode jenis buku maksimal 2 karakter',
                'kodejenisbuku.unique' => 'Kode jenis buku sudah digunakan',
                'jenisbuku.required' => 'Nama jenis buku harus diisi',
                'jenisbuku.max' => 'Nama jenis buku maksimal 30 karakter',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $jenisbuku = BpJenisbuku::insertInPlace($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
                'data' => $jenisbuku,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($kodejenisbuku)
    {
        try {
            $jenisbuku = BpJenisbuku::find($kodejenisbuku);

            if (!$jenisbuku) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $jenisbuku,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $kodejenisbuku)
    {
        try {
            $jenisbuku = BpJenisbuku::find($kodejenisbuku);

            if (!$jenisbuku) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'jenisbuku' => 'required|string|max:30',
            ], [
                'jenisbuku.required' => 'Nama jenis buku harus diisi',
                'jenisbuku.max' => 'Nama jenis buku maksimal 30 karakter',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = BpJenisbuku::updateInPlace($kodejenisbuku, $request->only('jenisbuku'));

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

    public function destroy($kodejenisbuku)
    {
        try {
            $jenisbuku = BpJenisbuku::find($kodejenisbuku);

            if (!$jenisbuku) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $jenisbuku->delete();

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
            $data = BpJenisbuku::getListData();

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

