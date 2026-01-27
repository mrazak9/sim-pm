<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PeriodeAudit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PeriodeAuditController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = PeriodeAudit::query();

            // Filter by status
            if ($request->has('status')) {
                if ($request->status === 'aktif') {
                    $query->aktif();
                } elseif ($request->status === 'nonaktif') {
                    $query->nonAktif();
                }
            }

            // Search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('periodeaudit', 'ILIKE', "%{$search}%")
                        ->orWhere('keterangan', 'ILIKE', "%{$search}%");
                });
            }

            $query->orderBy('periodeaudit', 'desc');

            $perPage = (int) $request->get('per_page', 15);
            $data = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $data->items(),
                'meta' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'from' => $data->firstItem() ?? 0,
                    'to' => $data->lastItem() ?? 0,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('PeriodeAudit index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data periode audit',
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'periodeaudit' => 'required|string|max:5|unique:simmutu.mutu.au_periodeaudit,periodeaudit',
                'keterangan' => 'required|string|max:255',
                'isaktif' => 'required|in:Y,T',
                'tglawal' => 'required|date',
                'tglakhir' => 'required|date|after_or_equal:tglawal',
            ]);

            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $validated['t_username'] = $username;
            $validated['t_ipaddress'] = substr($request->ip(), 0, 30);
            $validated['t_updatetime'] = now()->format('Y-m-d H:i:s');

            $periode = PeriodeAudit::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Periode audit berhasil ditambahkan',
                'data' => $periode,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('PeriodeAudit store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan periode audit',
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $periode = PeriodeAudit::where('periodeaudit', $id)->first();

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode audit tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $periode,
            ]);
        } catch (\Exception $e) {
            Log::error('PeriodeAudit show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data periode audit',
            ], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $periode = PeriodeAudit::where('periodeaudit', $id)->first();

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode audit tidak ditemukan',
                ], 404);
            }

            $validated = $request->validate([
                'keterangan' => 'required|string|max:255',
                'isaktif' => 'required|in:Y,T',
                'tglawal' => 'required|date',
                'tglakhir' => 'required|date|after_or_equal:tglawal',
            ]);

            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $validated['t_username'] = $username;
            $validated['t_ipaddress'] = substr($request->ip(), 0, 30);
            $validated['t_updatetime'] = now()->format('Y-m-d H:i:s');

            $periode->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Periode audit berhasil diupdate',
                'data' => $periode->fresh(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('PeriodeAudit update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate periode audit',
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $periode = PeriodeAudit::where('periodeaudit', $id)->first();

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode audit tidak ditemukan',
                ], 404);
            }

            $periode->delete();

            return response()->json([
                'success' => true,
                'message' => 'Periode audit berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('PeriodeAudit destroy error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus periode audit',
            ], 500);
        }
    }

    public function active(): JsonResponse
    {
        try {
            $data = PeriodeAudit::aktif()->orderBy('periodeaudit', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('PeriodeAudit active error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data periode audit aktif',
            ], 500);
        }
    }

    public function toggleStatus(string $id): JsonResponse
    {
        try {
            $periode = PeriodeAudit::where('periodeaudit', $id)->first();

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode audit tidak ditemukan',
                ], 404);
            }

            $periode->isaktif = $periode->isaktif === 'Y' ? 'T' : 'Y';

            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $periode->t_username = $username;
            $periode->t_ipaddress = substr(request()->ip(), 0, 30);
            $periode->t_updatetime = now()->format('Y-m-d H:i:s');
            $periode->save();

            return response()->json([
                'success' => true,
                'message' => 'Status periode audit berhasil diubah',
                'data' => $periode,
            ]);
        } catch (\Exception $e) {
            Log::error('PeriodeAudit toggleStatus error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status periode audit',
            ], 500);
        }
    }
}

