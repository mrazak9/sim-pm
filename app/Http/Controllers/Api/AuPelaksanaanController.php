<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuPelaksanaanRequest;
use App\Http\Requests\UpdateAuPelaksanaanRequest;
use App\Http\Resources\AuPelaksanaanResource;
use App\Services\AuPelaksanaanService;

class AuPelaksanaanController extends Controller
{
    protected $service;

    public function __construct(AuPelaksanaanService $service)
    {
        $this->service = $service;
    }

    public function index($kodelap)
    {
        try {
            $pelaksanaan = $this->service->getAllPelaksanaan($kodelap);
            return AuPelaksanaanResource::collection($pelaksanaan);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data daftar hadir',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreAuPelaksanaanRequest $request, $kodelap)
    {
        try {
            $pelaksanaan = $this->service->createPelaksanaan($kodelap, $request->validated());

            return response()->json([
                'message' => 'Data daftar hadir berhasil ditambahkan',
                'data' => new AuPelaksanaanResource($pelaksanaan)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan data daftar hadir',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($kodepelaksanaan)
    {
        try {
            $pelaksanaan = $this->service->getPelaksanaanById($kodepelaksanaan);
            return new AuPelaksanaanResource($pelaksanaan);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Data daftar hadir tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(UpdateAuPelaksanaanRequest $request, $kodepelaksanaan)
    {
        try {
            $pelaksanaan = $this->service->updatePelaksanaan($kodepelaksanaan, $request->validated());

            return response()->json([
                'message' => 'Data daftar hadir berhasil diupdate',
                'data' => new AuPelaksanaanResource($pelaksanaan)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengupdate data daftar hadir',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($kodepelaksanaan)
    {
        try {
            $this->service->deletePelaksanaan($kodepelaksanaan);

            return response()->json([
                'message' => 'Data daftar hadir berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus data daftar hadir',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
