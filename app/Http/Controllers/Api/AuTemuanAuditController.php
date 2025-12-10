<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuTemuanAuditRequest;
use App\Http\Requests\UpdateAuTemuanAuditRequest;
use App\Http\Resources\AuTemuanAuditResource;
use App\Services\AuTemuanAuditService;

class AuTemuanAuditController extends Controller
{
    protected $service;

    public function __construct(AuTemuanAuditService $service)
    {
        $this->service = $service;
    }

    public function index($kodelap)
    {
        try {
            $temuan = $this->service->getAllTemuan($kodelap);
            return AuTemuanAuditResource::collection($temuan);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data temuan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreAuTemuanAuditRequest $request, $kodelap)
    {
        try {
            $temuan = $this->service->createTemuan($kodelap, $request->validated());

            return response()->json([
                'message' => 'Temuan audit berhasil ditambahkan',
                'data' => new AuTemuanAuditResource($temuan)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan temuan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($notemuan)
    {
        try {
            $temuan = $this->service->getTemuanById($notemuan);
            return new AuTemuanAuditResource($temuan);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Temuan audit tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(UpdateAuTemuanAuditRequest $request, $notemuan)
    {
        try {
            $temuan = $this->service->updateTemuan($notemuan, $request->validated());

            return response()->json([
                'message' => 'Temuan audit berhasil diupdate',
                'data' => new AuTemuanAuditResource($temuan)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengupdate temuan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($notemuan)
    {
        try {
            $this->service->deleteTemuan($notemuan);

            return response()->json([
                'message' => 'Temuan audit berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus temuan audit',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
