<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuLaporanAuditRequest;
use App\Http\Requests\UpdateAuLaporanAuditRequest;
use App\Http\Resources\AuLaporanAuditResource;
use App\Services\AuLaporanAuditService;
use Illuminate\Http\Request;

class AuLaporanAuditController extends Controller
{
    protected $service;

    public function __construct(AuLaporanAuditService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        try {
            $filters = [
                'periodeaudit' => $request->periodeaudit,
                'kodeunit' => $request->kodeunit,
                'isselesai' => $request->isselesai,
                'search' => $request->search,
                'per_page' => $request->per_page ?? 10,
            ];

            $laporan = $this->service->getAllLaporan($filters);

            return AuLaporanAuditResource::collection($laporan);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data laporan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($kodelap)
    {
        try {
            $laporan = $this->service->getLaporanById($kodelap);
            return new AuLaporanAuditResource($laporan);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Laporan audit tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function store(StoreAuLaporanAuditRequest $request)
    {
        try {
            $laporan = $this->service->createLaporan($request->validated());

            return response()->json([
                'message' => 'Laporan audit berhasil dibuat',
                'data' => new AuLaporanAuditResource($laporan)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat laporan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateAuLaporanAuditRequest $request, $kodelap)
    {
        try {
            $laporan = $this->service->updateLaporan($kodelap, $request->validated());

            return response()->json([
                'message' => 'Laporan audit berhasil diupdate',
                'data' => new AuLaporanAuditResource($laporan)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengupdate laporan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($kodelap)
    {
        try {
            $this->service->deleteLaporan($kodelap);

            return response()->json([
                'message' => 'Laporan audit berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus laporan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
