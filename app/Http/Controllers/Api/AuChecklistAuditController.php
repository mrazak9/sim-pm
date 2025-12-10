<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuChecklistAuditRequest;
use App\Http\Requests\UpdateAuChecklistAuditRequest;
use App\Http\Resources\AuChecklistAuditResource;
use App\Services\AuChecklistService;

class AuChecklistAuditController extends Controller
{
    protected $service;

    public function __construct(AuChecklistService $service)
    {
        $this->service = $service;
    }

    public function index($kodelap)
    {
        try {
            $checklist = $this->service->getAllChecklist($kodelap);
            return AuChecklistAuditResource::collection($checklist);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data checklist',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreAuChecklistAuditRequest $request, $kodelap)
    {
        try {
            $checklist = $this->service->createChecklist($kodelap, $request->validated());

            return response()->json([
                'message' => 'Checklist berhasil ditambahkan',
                'data' => new AuChecklistAuditResource($checklist)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan checklist',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($nochecklist)
    {
        try {
            $checklist = $this->service->getChecklistById($nochecklist);
            return new AuChecklistAuditResource($checklist);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Checklist tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(UpdateAuChecklistAuditRequest $request, $nochecklist)
    {
        try {
            $checklist = $this->service->updateChecklist($nochecklist, $request->validated());

            return response()->json([
                'message' => 'Checklist berhasil diupdate',
                'data' => new AuChecklistAuditResource($checklist)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengupdate checklist',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($nochecklist)
    {
        try {
            $this->service->deleteChecklist($nochecklist);

            return response()->json([
                'message' => 'Checklist berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus checklist',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
