<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuPenugasanRequest;
use App\Http\Requests\UpdateAuPenugasanRequest;
use App\Http\Resources\AuPenugasanResource;
use App\Services\AuPenugasanService;
use Illuminate\Http\Request;

class AuPenugasanController extends Controller
{
    protected $service;

    public function __construct(AuPenugasanService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        try {
            $perPage = (int) $request->input('per_page', 10);
            $search = $request->input('search');
            $periodeaudit = $request->input('periodeaudit');

            $penugasan = $this->service->getAllPenugasan($perPage, $search, $periodeaudit);

            return AuPenugasanResource::collection($penugasan);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data penugasan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(StoreAuPenugasanRequest $request)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('filesk')) {
                $data['filesk'] = $request->file('filesk');
            }

            $penugasan = $this->service->createPenugasan($data);

            return response()->json([
                'success' => true,
                'message' => 'Penugasan berhasil ditambahkan',
                'data' => new AuPenugasanResource($penugasan),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan penugasan',
                'error' => $e->getMessage(),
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
                    'message' => 'Penugasan tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new AuPenugasanResource($penugasan),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data penugasan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateAuPenugasanRequest $request, $id)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('filesk')) {
                $data['filesk'] = $request->file('filesk');
            }

            $penugasan = $this->service->updatePenugasan($id, $data);

            if (!$penugasan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penugasan tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Penugasan berhasil diperbarui',
                'data' => new AuPenugasanResource($penugasan),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui penugasan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->service->deletePenugasan($id);

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penugasan tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Penugasan berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus penugasan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
