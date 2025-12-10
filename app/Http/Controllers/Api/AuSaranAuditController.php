<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuSaranAuditRequest;
use App\Http\Requests\UpdateAuSaranAuditRequest;
use App\Http\Resources\AuSaranAuditResource;
use App\Services\AuSaranAuditService;

class AuSaranAuditController extends Controller
{
    protected $service;

    public function __construct(AuSaranAuditService $service)
    {
        $this->service = $service;
    }

    public function index($kodelap)
    {
        try {
            $saran = $this->service->getAllSaran($kodelap);
            return AuSaranAuditResource::collection($saran);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data temuan positif',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreAuSaranAuditRequest $request, $kodelap)
    {
        try {
            $saran = $this->service->createSaran($kodelap, $request->validated());

            return response()->json([
                'message' => 'Temuan positif berhasil ditambahkan',
                'data' => new AuSaranAuditResource($saran)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan temuan positif',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($kodesaranaudit)
    {
        try {
            $saran = $this->service->getSaranById($kodesaranaudit);
            return new AuSaranAuditResource($saran);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Temuan positif tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(UpdateAuSaranAuditRequest $request, $kodesaranaudit)
    {
        try {
            $saran = $this->service->updateSaran($kodesaranaudit, $request->validated());

            return response()->json([
                'message' => 'Temuan positif berhasil diupdate',
                'data' => new AuSaranAuditResource($saran)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengupdate temuan positif',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($kodesaranaudit)
    {
        try {
            $this->service->deleteSaran($kodesaranaudit);

            return response()->json([
                'message' => 'Temuan positif berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus temuan positif',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
