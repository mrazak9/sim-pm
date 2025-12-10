<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuPeriodequisioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuPeriodequisionerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);
            $sortBy = $request->input('sort_by', 'periodequisioner');
            $sortDir = $request->input('sort_dir', 'desc');

            $filters = [
                'search' => $request->input('search'),
                'isaktif' => $request->input('isaktif'),
                'tglawal_from' => $request->input('tglawal_from'),
                'tglawal_to' => $request->input('tglawal_to'),
            ];

            $result = QuPeriodequisioner::getFilteredData($filters, $page, $perPage, $sortBy, $sortDir);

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
            'periodequisioner' => 'required|string|max:20',
            'namaperiodequisioner' => 'required|string|max:255',
            'tglawal' => 'required|date',
            'tglakhir' => 'required|date|after_or_equal:tglawal',
            'isaktif' => 'required|in:Y,T',
        ], [
            'periodequisioner.required' => 'Kode periode harus diisi',
            'periodequisioner.max' => 'Kode periode maksimal 20 karakter',
            'namaperiodequisioner.required' => 'Nama periode harus diisi',
            'namaperiodequisioner.max' => 'Nama periode maksimal 255 karakter',
            'tglawal.required' => 'Tanggal awal harus diisi',
            'tglawal.date' => 'Format tanggal awal tidak valid',
            'tglakhir.required' => 'Tanggal akhir harus diisi',
            'tglakhir.date' => 'Format tanggal akhir tidak valid',
            'tglakhir.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal',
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
        if (QuPeriodequisioner::checkKodeExists($request->periodequisioner)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode periode sudah digunakan',
                'errors' => ['periodequisioner' => ['Kode periode sudah digunakan']],
            ], 422);
        }

        try {
            $data = [
                'periodequisioner' => $request->periodequisioner,
                'namaperiodequisioner' => $request->namaperiodequisioner,
                'tglawal' => $request->tglawal,
                'tglakhir' => $request->tglakhir,
                'isaktif' => $request->isaktif,
            ];

            QuPeriodequisioner::createData($data);

            return response()->json([
                'success' => true,
                'message' => 'Periode kuesioner berhasil ditambahkan',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan periode: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($periodequisioner)
    {
        try {
            $data = QuPeriodequisioner::findByKode($periodequisioner);

            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode tidak ditemukan',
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

    public function update(Request $request, $periodequisioner)
    {
        $validator = Validator::make($request->all(), [
            'namaperiodequisioner' => 'required|string|max:255',
            'tglawal' => 'required|date',
            'tglakhir' => 'required|date|after_or_equal:tglawal',
            'isaktif' => 'required|in:Y,T',
        ], [
            'namaperiodequisioner.required' => 'Nama periode harus diisi',
            'namaperiodequisioner.max' => 'Nama periode maksimal 255 karakter',
            'tglawal.required' => 'Tanggal awal harus diisi',
            'tglawal.date' => 'Format tanggal awal tidak valid',
            'tglakhir.required' => 'Tanggal akhir harus diisi',
            'tglakhir.date' => 'Format tanggal akhir tidak valid',
            'tglakhir.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal',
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
            $existing = QuPeriodequisioner::findByKode($periodequisioner);
            if (!$existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode tidak ditemukan',
                ], 404);
            }

            $data = [
                'namaperiodequisioner' => $request->namaperiodequisioner,
                'tglawal' => $request->tglawal,
                'tglakhir' => $request->tglakhir,
                'isaktif' => $request->isaktif,
            ];

            QuPeriodequisioner::updateData($periodequisioner, $data);

            return response()->json([
                'success' => true,
                'message' => 'Periode kuesioner berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate periode: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($periodequisioner)
    {
        try {
            $existing = QuPeriodequisioner::findByKode($periodequisioner);
            if (!$existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode tidak ditemukan',
                ], 404);
            }

            QuPeriodequisioner::deleteData($periodequisioner);

            return response()->json([
                'success' => true,
                'message' => 'Periode kuesioner berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus periode: ' . $e->getMessage(),
            ], 500);
        }
    }
}
