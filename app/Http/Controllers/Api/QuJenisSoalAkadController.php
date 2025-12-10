<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuJenisSoalAkad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuJenisSoalAkadController extends Controller
{
    public function index(Request $request)
    {
        $query = QuJenisSoalAkad::query();

        if ($request->has('search') && $request->search) {
            $query->where('namajenissoal', 'ilike', '%' . $request->search . '%');
        }

        $perPage = $request->get('per_page', 10);
        $data = $query->orderBy('idjenissoal')->paginate($perPage);

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'namajenissoal' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data = QuJenisSoalAkad::create([
                'namajenissoal' => $request->namajenissoal,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jenis soal berhasil ditambahkan',
                'data' => $data,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan jenis soal',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $data = QuJenisSoalAkad::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis soal tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = QuJenisSoalAkad::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis soal tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'namajenissoal' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data->update([
                'namajenissoal' => $request->namajenissoal,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jenis soal berhasil diupdate',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate jenis soal',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $data = QuJenisSoalAkad::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis soal tidak ditemukan',
            ], 404);
        }

        try {
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Jenis soal berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus jenis soal',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function all()
    {
        $data = QuJenisSoalAkad::orderBy('namajenissoal')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
