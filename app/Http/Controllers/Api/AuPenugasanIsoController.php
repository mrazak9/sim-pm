<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuPenugasanIsoRequest;
use App\Http\Requests\UpdateAuPenugasanIsoRequest;
use App\Http\Resources\AuPenugasanIsoResource;
use App\Services\AuPenugasanIsoService;
use Illuminate\Http\Request;

class AuPenugasanIsoController extends Controller
{
    protected $service;

    public function __construct(AuPenugasanIsoService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        try {
            $filters = $request->only(['periodeauditiso', 'search']);
            $penugasan = $this->service->getAllPenugasan($filters);

            return response()->json([
                'success' => true,
                'data' => AuPenugasanIsoResource::collection($penugasan)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data penugasan ISO',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $penugasan = $this->service->getPenugasanById($id);

            if (!$penugasan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penugasan ISO tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new AuPenugasanIsoResource($penugasan)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data penugasan ISO',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreAuPenugasanIsoRequest $request)
    {
        try {
            $penugasan = $this->service->createPenugasan($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Penugasan ISO berhasil ditambahkan',
                'data' => new AuPenugasanIsoResource($penugasan)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan penugasan ISO',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateAuPenugasanIsoRequest $request, $id)
    {
        try {
            $penugasan = $this->service->updatePenugasan($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Penugasan ISO berhasil diperbarui',
                'data' => new AuPenugasanIsoResource($penugasan)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui penugasan ISO',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->deletePenugasan($id);

            return response()->json([
                'success' => true,
                'message' => 'Penugasan ISO berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus penugasan ISO',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
