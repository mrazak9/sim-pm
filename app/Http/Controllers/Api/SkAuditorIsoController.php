<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SkAuditorIso;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SkAuditorIsoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = SkAuditorIso::query();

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
                    $q->where('pengangkataniso', 'ILIKE', "%{$search}%")
                        ->orWhere('keterangan', 'ILIKE', "%{$search}%")
                        ->orWhere('nosk', 'ILIKE', "%{$search}%");
                });
            }

            $query->orderBy('pengangkataniso', 'desc');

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
            Log::error('SkAuditorIso index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data SK Auditor ISO',
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'pengangkataniso' => 'required|string|max:5|unique:simmutu.mutu.au_pengangkataniso,pengangkataniso',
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

            $sk = SkAuditorIso::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'SK Auditor ISO berhasil ditambahkan',
                'data' => $sk,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('SkAuditorIso store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan SK Auditor ISO',
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $sk = SkAuditorIso::where('pengangkataniso', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor ISO tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $sk,
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorIso show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data SK Auditor ISO',
            ], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $sk = SkAuditorIso::where('pengangkataniso', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor ISO tidak ditemukan',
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
                'message' => 'SK Auditor ISO berhasil diupdate',
                'data' => $sk->fresh(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('SkAuditorIso update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate SK Auditor ISO',
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $sk = SkAuditorIso::where('pengangkataniso', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor ISO tidak ditemukan',
                ], 404);
            }

            $sk->delete();

            return response()->json([
                'success' => true,
                'message' => 'SK Auditor ISO berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorIso destroy error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus SK Auditor ISO',
            ], 500);
        }
    }

    public function active(): JsonResponse
    {
        try {
            $data = SkAuditorIso::aktif()->orderBy('pengangkataniso', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorIso active error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data SK Auditor ISO aktif',
            ], 500);
        }
    }

    public function toggleStatus(string $id): JsonResponse
    {
        try {
            $sk = SkAuditorIso::where('pengangkataniso', $id)->first();

            if (!$sk) {
                return response()->json([
                    'success' => false,
                    'message' => 'SK Auditor ISO tidak ditemukan',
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
                'message' => 'Status SK Auditor ISO berhasil diubah',
                'data' => $sk,
            ]);
        } catch (\Exception $e) {
            Log::error('SkAuditorIso toggleStatus error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status SK Auditor ISO',
            ], 500);
        }
    }
}

