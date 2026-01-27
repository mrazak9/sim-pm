<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisDokumen;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class JenisDokumenController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = JenisDokumen::query();

            // Filter by tipe
            if ($request->has('tipedoc') && $request->tipedoc) {
                $query->where('tipedoc', $request->tipedoc);
            }

            // Filter by status
            if ($request->has('isaktif') && $request->isaktif !== '') {
                $query->where('isaktif', $request->isaktif);
            }

            // Search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('kodejnsdoc', 'ILIKE', "%{$search}%")
                        ->orWhere('jnsdoc', 'ILIKE', "%{$search}%");
                });
            }

            $list = $query->orderBy('nourut')->orderBy('kodejnsdoc')->paginate($request->get('per_page', 15));

            $data = collect($list->items())->map(fn($item) => $this->formatResponse($item));

            return response()->json([
                'success' => true,
                'data' => $data,
                'meta' => [
                    'current_page' => $list->currentPage(),
                    'last_page' => $list->lastPage(),
                    'per_page' => $list->perPage(),
                    'total' => $list->total(),
                    'from' => $list->firstItem(),
                    'to' => $list->lastItem(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch jenis dokumen', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Gagal mengambil data'], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'kodejnsdoc' => 'required|string|max:5|unique:simmutu.mutu.iso_jenisdoc,kodejnsdoc',
                'jnsdoc' => 'required|string|max:50',
                'tipedoc' => 'required|in:I,E',
                'formatnodoc' => 'nullable|string|max:100',
                'nourut' => 'nullable|integer',
                'isaktif' => 'nullable|in:Y,N',
            ]);

            $item = new JenisDokumen();
            $item->kodejnsdoc = $request->kodejnsdoc;
            $item->jnsdoc = $request->jnsdoc;
            $item->tipedoc = $request->tipedoc;
            $item->formatnodoc = $request->formatnodoc;
            $item->nourut = $request->nourut ?? 0;
            $item->isaktif = $request->isaktif ?? 'Y';
            $item->t_username = auth()->user()?->username ?? 'system';
            $item->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $item->t_updatetime = now()->format('Y-m-d H:i:s');
            $item->save();

            return response()->json([
                'success' => true,
                'message' => 'Jenis Dokumen berhasil ditambahkan',
                'data' => $this->formatResponse($item),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create jenis dokumen', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Gagal menambahkan data'], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $item = JenisDokumen::find($id);
            if (!$item) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            }
            return response()->json(['success' => true, 'data' => $this->formatResponse($item)]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengambil data'], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $item = JenisDokumen::find($id);
            if (!$item) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            }

            $request->validate([
                'jnsdoc' => 'sometimes|string|max:50',
                'tipedoc' => 'sometimes|in:I,E',
                'formatnodoc' => 'nullable|string|max:100',
                'nourut' => 'nullable|integer',
                'isaktif' => 'nullable|in:Y,N',
            ]);

            if ($request->has('jnsdoc')) $item->jnsdoc = $request->jnsdoc;
            if ($request->has('tipedoc')) $item->tipedoc = $request->tipedoc;
            if ($request->has('formatnodoc')) $item->formatnodoc = $request->formatnodoc;
            if ($request->has('nourut')) $item->nourut = $request->nourut;
            if ($request->has('isaktif')) $item->isaktif = $request->isaktif;

            $item->t_username = auth()->user()?->username ?? 'system';
            $item->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $item->t_updatetime = now()->format('Y-m-d H:i:s');
            $item->save();

            return response()->json([
                'success' => true,
                'message' => 'Jenis Dokumen berhasil diupdate',
                'data' => $this->formatResponse($item),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Failed to update jenis dokumen', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Gagal mengupdate data'], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $item = JenisDokumen::find($id);
            if (!$item) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            }
            $item->delete();
            return response()->json(['success' => true, 'message' => 'Jenis Dokumen berhasil dihapus']);
        } catch (\Exception $e) {
            Log::error('Failed to delete jenis dokumen', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        }
    }

    public function toggleActive(string $id): JsonResponse
    {
        try {
            $item = JenisDokumen::find($id);
            if (!$item) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            }

            $item->isaktif = $item->isaktif === 'Y' ? 'N' : 'Y';
            $item->t_username = auth()->user()?->username ?? 'system';
            $item->t_ipaddress = request()->ip() ?? '127.0.0.1';
            $item->t_updatetime = now()->format('Y-m-d H:i:s');
            $item->save();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'data' => $this->formatResponse($item),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengubah status'], 500);
        }
    }

    private function formatResponse(JenisDokumen $item): array
    {
        return [
            'id' => $item->kodejnsdoc,
            'kodejnsdoc' => $item->kodejnsdoc,
            'kode' => $item->kodejnsdoc,
            'jnsdoc' => $item->jnsdoc,
            'nama' => $item->jnsdoc,
            'tipedoc' => $item->tipedoc,
            'tipe_label' => $item->tipe_label,
            'formatnodoc' => $item->formatnodoc,
            'nourut' => $item->nourut,
            'isaktif' => $item->isaktif,
            'is_aktif' => $item->is_aktif,
            't_updatetime' => $item->t_updatetime,
        ];
    }
}

