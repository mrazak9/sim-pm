<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ManajemenRepresentatif;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ManajemenRepresentatifController extends Controller
{
    /**
     * Get all MR with filters and pagination
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = ManajemenRepresentatif::query();

            // Filter by status aktif
            if ($request->has('isaktif') && $request->isaktif !== '') {
                $query->where('isaktif', $request->isaktif);
            }

            // Search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('namalengkap', 'LIKE', "%{$search}%")
                        ->orWhere('nip', 'LIKE', "%{$search}%")
                        ->orWhere('nosk', 'LIKE', "%{$search}%");
                });
            }

            $mrList = $query->orderByDesc('idmr')->paginate($request->get('per_page', 15));

            $formattedData = collect($mrList->items())->map(function ($mr) {
                return $this->formatMrResponse($mr);
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'meta' => [
                    'current_page' => $mrList->currentPage(),
                    'last_page' => $mrList->lastPage(),
                    'per_page' => $mrList->perPage(),
                    'total' => $mrList->total(),
                    'from' => $mrList->firstItem(),
                    'to' => $mrList->lastItem(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch MR list', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data Manajemen Representatif',
            ], 500);
        }
    }

    /**
     * Store new MR
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'namalengkap' => 'required|string|max:100',
                'nip' => 'nullable|string|max:20',
                'tglawal' => 'nullable|date',
                'tglakhir' => 'nullable|date|after_or_equal:tglawal',
                'nosk' => 'nullable|string|max:30',
                'tglsk' => 'nullable|date',
                'isaktif' => 'nullable|in:Y,N',
                'fileskmr' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ]);

            $mr = new ManajemenRepresentatif();
            $mr->namalengkap = $request->namalengkap;
            $mr->nip = $request->nip;
            $mr->tglawal = $request->tglawal;
            $mr->tglakhir = $request->tglakhir;
            $mr->nosk = $request->nosk;
            $mr->tglsk = $request->tglsk;
            $mr->isaktif = $request->isaktif ?? 'Y';

            // Handle file upload
            if ($request->hasFile('fileskmr')) {
                $file = $request->file('fileskmr');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/sk-mr', $filename);
                $mr->fileskmr = $filename;
            }

            $mr->t_username = auth()->user()?->username ?? 'system';
            $mr->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $mr->t_updatetime = now()->format('Y-m-d H:i:s');
            $mr->save();

            Log::info('MR created', ['idmr' => $mr->idmr]);

            return response()->json([
                'success' => true,
                'message' => 'Manajemen Representatif berhasil ditambahkan',
                'data' => $this->formatMrResponse($mr),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create MR', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan Manajemen Representatif',
            ], 500);
        }
    }

    /**
     * Get single MR
     */
    public function show(int $id): JsonResponse
    {
        try {
            $mr = ManajemenRepresentatif::find($id);

            if (!$mr) {
                return response()->json([
                    'success' => false,
                    'message' => 'Manajemen Representatif tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $this->formatMrResponse($mr),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch MR', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data Manajemen Representatif',
            ], 500);
        }
    }

    /**
     * Update MR
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $mr = ManajemenRepresentatif::find($id);

            if (!$mr) {
                return response()->json([
                    'success' => false,
                    'message' => 'Manajemen Representatif tidak ditemukan',
                ], 404);
            }

            $request->validate([
                'namalengkap' => 'sometimes|string|max:100',
                'nip' => 'nullable|string|max:20',
                'tglawal' => 'nullable|date',
                'tglakhir' => 'nullable|date',
                'nosk' => 'nullable|string|max:30',
                'tglsk' => 'nullable|date',
                'isaktif' => 'nullable|in:Y,N',
                'fileskmr' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ]);

            if ($request->has('namalengkap')) $mr->namalengkap = $request->namalengkap;
            if ($request->has('nip')) $mr->nip = $request->nip;
            if ($request->has('tglawal')) $mr->tglawal = $request->tglawal;
            if ($request->has('tglakhir')) $mr->tglakhir = $request->tglakhir;
            if ($request->has('nosk')) $mr->nosk = $request->nosk;
            if ($request->has('tglsk')) $mr->tglsk = $request->tglsk;
            if ($request->has('isaktif')) $mr->isaktif = $request->isaktif;

            // Handle file upload
            if ($request->hasFile('fileskmr')) {
                // Delete old file if exists
                if ($mr->fileskmr) {
                    Storage::delete('public/sk-mr/' . $mr->fileskmr);
                }
                $file = $request->file('fileskmr');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/sk-mr', $filename);
                $mr->fileskmr = $filename;
            }

            $mr->t_username = auth()->user()?->username ?? 'system';
            $mr->t_ipaddress = $request->ip() ?? '127.0.0.1';
            $mr->t_updatetime = now()->format('Y-m-d H:i:s');
            $mr->save();

            Log::info('MR updated', ['idmr' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Manajemen Representatif berhasil diupdate',
                'data' => $this->formatMrResponse($mr),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to update MR', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate Manajemen Representatif',
            ], 500);
        }
    }

    /**
     * Delete MR
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $mr = ManajemenRepresentatif::find($id);

            if (!$mr) {
                return response()->json([
                    'success' => false,
                    'message' => 'Manajemen Representatif tidak ditemukan',
                ], 404);
            }

            $mr->delete();

            Log::info('MR deleted', ['idmr' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Manajemen Representatif berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete MR', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus Manajemen Representatif',
            ], 500);
        }
    }

    /**
     * Toggle active status
     */
    public function toggleActive(int $id): JsonResponse
    {
        try {
            $mr = ManajemenRepresentatif::find($id);

            if (!$mr) {
                return response()->json([
                    'success' => false,
                    'message' => 'Manajemen Representatif tidak ditemukan',
                ], 404);
            }

            $mr->isaktif = $mr->isaktif === 'Y' ? 'N' : 'Y';
            $mr->t_username = auth()->user()?->username ?? 'system';
            $mr->t_ipaddress = request()->ip() ?? '127.0.0.1';
            $mr->t_updatetime = now()->format('Y-m-d H:i:s');
            $mr->save();

            Log::info('MR status toggled', ['idmr' => $id, 'isaktif' => $mr->isaktif]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'data' => $this->formatMrResponse($mr),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to toggle MR status', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status',
            ], 500);
        }
    }

    /**
     * Download SK file
     */
    public function downloadSk(int $id)
    {
        try {
            $mr = ManajemenRepresentatif::find($id);

            if (!$mr || !$mr->fileskmr) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak ditemukan',
                ], 404);
            }

            $filePath = storage_path('app/public/sk-mr/' . $mr->fileskmr);

            if (!file_exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak ditemukan di server',
                ], 404);
            }

            return response()->download($filePath, $mr->fileskmr);
        } catch (\Exception $e) {
            Log::error('Failed to download SK file', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunduh file',
            ], 500);
        }
    }

    /**
     * Delete SK file
     */
    public function deleteSk(int $id): JsonResponse
    {
        try {
            $mr = ManajemenRepresentatif::find($id);

            if (!$mr) {
                return response()->json([
                    'success' => false,
                    'message' => 'Manajemen Representatif tidak ditemukan',
                ], 404);
            }

            if ($mr->fileskmr) {
                Storage::delete('public/sk-mr/' . $mr->fileskmr);
                $mr->fileskmr = null;
                $mr->t_username = auth()->user()?->username ?? 'system';
                $mr->t_ipaddress = request()->ip() ?? '127.0.0.1';
                $mr->t_updatetime = now()->format('Y-m-d H:i:s');
                $mr->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'File SK berhasil dihapus',
                'data' => $this->formatMrResponse($mr),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete SK file', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus file',
            ], 500);
        }
    }

    /**
     * Get active MR list for dropdown
     */
    public function active(): JsonResponse
    {
        try {
            $mrList = ManajemenRepresentatif::aktif()
                ->orderBy('namalengkap')
                ->get()
                ->map(function ($mr) {
                    return [
                        'id' => $mr->idmr,
                        'idmr' => $mr->idmr,
                        'nama' => $mr->namalengkap,
                        'label' => $mr->namalengkap,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $mrList,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch active MR', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data MR aktif',
            ], 500);
        }
    }

    /**
     * Format MR response
     */
    private function formatMrResponse(ManajemenRepresentatif $mr): array
    {
        return [
            'id' => $mr->idmr,
            'idmr' => $mr->idmr,
            'nip' => $mr->nip,
            'namalengkap' => $mr->namalengkap,
            'nama' => $mr->namalengkap,
            'tglawal' => $mr->tglawal?->format('Y-m-d'),
            'tglakhir' => $mr->tglakhir?->format('Y-m-d'),
            'nosk' => $mr->nosk,
            'tglsk' => $mr->tglsk?->format('Y-m-d'),
            'fileskmr' => $mr->fileskmr,
            'file_url' => $mr->fileskmr ? url('/storage/sk-mr/' . $mr->fileskmr) : null,
            'isaktif' => $mr->isaktif,
            'is_aktif' => $mr->is_aktif,
            't_username' => $mr->t_username,
            't_updatetime' => $mr->t_updatetime,
        ];
    }
}
