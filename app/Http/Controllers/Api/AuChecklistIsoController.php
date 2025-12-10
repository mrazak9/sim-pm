<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Referensi\StoreAuChecklistIsoRequest;
use App\Http\Requests\Referensi\UpdateAuChecklistIsoRequest;
use App\Http\Resources\Referensi\AuChecklistIsoResource;
use App\Services\AuChecklistIsoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuChecklistIsoController extends Controller
{
    protected AuChecklistIsoService $service;

    public function __construct(AuChecklistIsoService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['klausul', 'search']);
            $perPage = (int) $request->get('per_page', 15);

            $data = $this->service->getAll($filters, $perPage);

            return response()->json([
                'success' => true,
                'data' => AuChecklistIsoResource::collection($data)->response()->getData(true)['data'],
                'meta' => [
                    'current_page' => $data->currentPage(),
                    'from' => $data->firstItem(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'to' => $data->lastItem(),
                    'total' => $data->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(StoreAuChecklistIsoRequest $request): JsonResponse
    {
        try {
            $checklist = $this->service->create($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Checklist Audit ISO berhasil ditambahkan',
                'data' => new AuChecklistIsoResource($checklist),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $checklist = $this->service->getById($id);

            if (!$checklist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Checklist ISO tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new AuChecklistIsoResource($checklist),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateAuChecklistIsoRequest $request, $id): JsonResponse
    {
        try {
            $checklist = $this->service->update($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Checklist Audit ISO berhasil diupdate',
                'data' => new AuChecklistIsoResource($checklist),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Checklist Audit ISO berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function active(): JsonResponse
    {
        try {
            $data = $this->service->getActive();

            return response()->json([
                'success' => true,
                'data' => AuChecklistIsoResource::collection($data),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch active data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function toggleActive($id): JsonResponse
    {
        try {
            $checklist = $this->service->toggleActive($id);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'data' => new AuChecklistIsoResource($checklist),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
