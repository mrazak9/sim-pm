<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuJadwalAuditRequest;
use App\Http\Requests\UpdateAuJadwalAuditRequest;
use App\Http\Resources\AuJadwalAuditResource;
use App\Services\AuJadwalAuditService;

class AuJadwalAuditController extends Controller
{
    protected $service;

    public function __construct(AuJadwalAuditService $service)
    {
        $this->service = $service;
    }

    public function index($kodelap)
    {
        try {
            $jadwal = $this->service->getAllJadwal($kodelap);
            return AuJadwalAuditResource::collection($jadwal);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data jadwal audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreAuJadwalAuditRequest $request, $kodelap)
    {
        try {
            $jadwal = $this->service->createJadwal($kodelap, $request->validated());

            return response()->json([
                'message' => 'Jadwal audit berhasil ditambahkan',
                'data' => new AuJadwalAuditResource($jadwal)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan jadwal audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($kodejadwalaudit)
    {
        try {
            $jadwal = $this->service->getJadwalById($kodejadwalaudit);
            return new AuJadwalAuditResource($jadwal);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Jadwal audit tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(UpdateAuJadwalAuditRequest $request, $kodejadwalaudit)
    {
        try {
            $jadwal = $this->service->updateJadwal($kodejadwalaudit, $request->validated());

            return response()->json([
                'message' => 'Jadwal audit berhasil diupdate',
                'data' => new AuJadwalAuditResource($jadwal)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengupdate jadwal audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($kodejadwalaudit)
    {
        try {
            $this->service->deleteJadwal($kodejadwalaudit);

            return response()->json([
                'message' => 'Jadwal audit berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus jadwal audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
