<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuQuisioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuQuisionerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);
            $sortBy = $request->input('sort_by', 'kodequisioner');
            $sortDir = $request->input('sort_dir', 'asc');

            $filters = [
                'search' => $request->input('search'),
                'isaktif' => $request->input('isaktif'),
            ];

            $result = QuQuisioner::getFilteredData($filters, $page, $perPage, $sortBy, $sortDir);

            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => [
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                    'per_page' => $result['per_page'],
                    'total' => $result['total'],
                    'from' => (($result['current_page'] - 1) * $result['per_page']) + 1,
                    'to' => min($result['current_page'] * $result['per_page'], $result['total']),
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
        $validator = Validator::make($request->all(), [
            'kodequisioner' => 'required|string|max:20',
            'namaquisioner' => 'required|string|max:255',
            'isaktif' => 'required|in:Y,T',
        ], [
            'kodequisioner.required' => 'Kode kuesioner harus diisi',
            'kodequisioner.max' => 'Kode kuesioner maksimal 20 karakter',
            'namaquisioner.required' => 'Nama kuesioner harus diisi',
            'namaquisioner.max' => 'Nama kuesioner maksimal 255 karakter',
            'isaktif.required' => 'Status harus dipilih',
            'isaktif.in' => 'Status harus Y atau T',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Check if kode already exists
        if (QuQuisioner::checkKodeExists($request->kodequisioner)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode kuesioner sudah digunakan',
                'errors' => ['kodequisioner' => ['Kode kuesioner sudah digunakan']],
            ], 422);
        }

        try {
            $data = [
                'kodequisioner' => $request->kodequisioner,
                'namaquisioner' => $request->namaquisioner,
                'isaktif' => $request->isaktif,
            ];

            QuQuisioner::createData($data);

            return response()->json([
                'success' => true,
                'message' => 'Kuesioner berhasil ditambahkan',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan kuesioner: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($kodequisioner)
    {
        try {
            $data = QuQuisioner::findByKode($kodequisioner);

            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kuesioner tidak ditemukan',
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

    public function update(Request $request, $kodequisioner)
    {
        $validator = Validator::make($request->all(), [
            'namaquisioner' => 'required|string|max:255',
            'isaktif' => 'required|in:Y,T',
        ], [
            'namaquisioner.required' => 'Nama kuesioner harus diisi',
            'namaquisioner.max' => 'Nama kuesioner maksimal 255 karakter',
            'isaktif.required' => 'Status harus dipilih',
            'isaktif.in' => 'Status harus Y atau T',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $existing = QuQuisioner::findByKode($kodequisioner);
            if (!$existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kuesioner tidak ditemukan',
                ], 404);
            }

            $data = [
                'namaquisioner' => $request->namaquisioner,
                'isaktif' => $request->isaktif,
            ];

            QuQuisioner::updateData($kodequisioner, $data);

            return response()->json([
                'success' => true,
                'message' => 'Kuesioner berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate kuesioner: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($kodequisioner)
    {
        try {
            $existing = QuQuisioner::findByKode($kodequisioner);
            if (!$existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kuesioner tidak ditemukan',
                ], 404);
            }

            QuQuisioner::deleteData($kodequisioner);

            return response()->json([
                'success' => true,
                'message' => 'Kuesioner berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kuesioner: ' . $e->getMessage(),
            ], 500);
        }
    }
}
