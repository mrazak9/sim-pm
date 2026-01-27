<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SkAuditorInternal;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SkAuditorInternalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = SkAuditorInternal::query();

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
                    $q->where('pengangkatan', 'ILIKE', "%{$search}%")
                        ->orWhere('keterangan', 'ILIKE', "%{$search}%")
                        ->orWhere('nosk', 'ILIKE', "%{$search}%");
                });
            }

            $query->orderBy('pengangkatan', 'desc');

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
            Log::error('SkAuditorInternal index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data SK Auditor Internal',
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'pengangkatan' => 'required|string|max:5|unique:simmutu.mutu.au_pengangkatan,pengangkatan',
                'keterangan' => 'required|string|max:255',
                'isaktif' => 'required|in:Y,T',
                'tglsk' => 'required|date',
                'nosk' => 'nullable|string|max:100',
            ]);

            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $validated['t_username'] = $username;
            $validated['t_ipaddress'] = substr($request->ip(), 0, 30);
            $validated['t_updatetime'] = now()->format('Y-m-d H:i:s');

            $sk = SkAuditorInternal::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'SK Auditor Internal berhasil ditambahkan',
                'data' => $sk,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('SkAuditorInternal store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan SK Auditor Internal',
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $sk = SkAuditorInternal::where('pengangkatan', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor Internal tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $sk,
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorInternal show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data SK Auditor Internal',
            ], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $sk = SkAuditorInternal::where('pengangkatan', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor Internal tidak ditemukan',
                ], 404);
            }

            $validated = $request->validate([
                'keterangan' => 'required|string|max:255',
                'isaktif' => 'required|in:Y,T',
                'tglsk' => 'required|date',
                'nosk' => 'nullable|string|max:100',
            ]);

            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $validated['t_username'] = $username;
            $validated['t_ipaddress'] = substr($request->ip(), 0, 30);
            $validated['t_updatetime'] = now()->format('Y-m-d H:i:s');

            $sk->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'SK Auditor Internal berhasil diupdate',
                'data' => $sk->fresh(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('SkAuditorInternal update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate SK Auditor Internal',
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $sk = SkAuditorInternal::where('pengangkatan', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor Internal tidak ditemukan',
                ], 404);
            }

            $sk->delete();

            return response()->json([
                'success' => true,
                'message' => 'SK Auditor Internal berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorInternal destroy error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus SK Auditor Internal',
            ], 500);
        }
    }

    public function active(): JsonResponse
    {
        try {
            $data = SkAuditorInternal::aktif()->orderBy('pengangkatan', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorInternal active error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data SK Auditor Internal aktif',
            ], 500);
        }
    }

    public function toggleStatus(string $id): JsonResponse
    {
        try {
            $sk = SkAuditorInternal::where('pengangkatan', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor Internal tidak ditemukan',
                ], 404);
            }

            $sk->isaktif = $sk->isaktif === 'Y' ? 'T' : 'Y';

            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $sk->t_username = $username;
            $sk->t_ipaddress = substr(request()->ip(), 0, 30);
            $sk->t_updatetime = now()->format('Y-m-d H:i:s');
            $sk->save();

            return response()->json([
                'success' => true,
                'message' => 'Status SK Auditor Internal berhasil diubah',
                'data' => $sk,
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorInternal toggleStatus error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status SK Auditor Internal',
            ], 500);
        }
    }
}

