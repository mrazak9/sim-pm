<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BadanSertifikasiIso;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BadanSertifikasiIsoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = BadanSertifikasiIso::query();

            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('kodebiroiso', 'ILIKE', "%{$search}%")
                        ->orWhere('namabiroiso', 'ILIKE', "%{$search}%")
                        ->orWhere('kota', 'ILIKE', "%{$search}%")
                        ->orWhere('negara', 'ILIKE', "%{$search}%");
                });
            }

            $query->orderBy('namabiroiso', 'asc');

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
            Log::error('BadanSertifikasiIso index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data badan sertifikasi ISO',
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'kodebiroiso' => 'required|string|max:5|unique:simmutu.mutu.ms_biroiso,kodebiroiso',
                'namabiroiso' => 'required|string|max:100',
                'alamat' => 'nullable|string|max:200',
                'kota' => 'nullable|string|max:100',
                'negara' => 'nullable|string|max:100',
                'telp' => 'nullable|string|max:15',
                'email' => 'nullable|email|max:100',
            ]);

            // Get username and truncate if needed
            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $validated['t_username'] = $username;
            $validated['t_ipaddress'] = substr($request->ip(), 0, 30);
            $validated['t_updatetime'] = now()->format('Y-m-d H:i:s');

            $badan = BadanSertifikasiIso::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Badan sertifikasi ISO berhasil ditambahkan',
                'data' => $badan,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasiIso store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan badan sertifikasi ISO',
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $badan = BadanSertifikasiIso::where('kodebiroiso', $id)->first();

            if (!$badan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Badan sertifikasi ISO tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $badan,
            ]);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasiIso show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data badan sertifikasi ISO',
            ], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $badan = BadanSertifikasiIso::where('kodebiroiso', $id)->first();

            if (!$badan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Badan sertifikasi ISO tidak ditemukan',
                ], 404);
            }

            $validated = $request->validate([
                'namabiroiso' => 'required|string|max:100',
                'alamat' => 'nullable|string|max:200',
                'kota' => 'nullable|string|max:100',
                'negara' => 'nullable|string|max:100',
                'telp' => 'nullable|string|max:15',
                'email' => 'nullable|email|max:100',
            ]);

            // Get username and truncate if needed
            $username = Auth::user()->username ?? 'system';
            if (strlen($username) > 30) {
                $username = substr($username, 0, 30);
            }

            $validated['t_username'] = $username;
            $validated['t_ipaddress'] = substr($request->ip(), 0, 30);
            $validated['t_updatetime'] = now()->format('Y-m-d H:i:s');

            $badan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Badan sertifikasi ISO berhasil diupdate',
                'data' => $badan->fresh(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasiIso update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate badan sertifikasi ISO',
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $badan = BadanSertifikasiIso::where('kodebiroiso', $id)->first();

            if (!$badan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Badan sertifikasi ISO tidak ditemukan',
                ], 404);
            }

            $badan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Badan sertifikasi ISO berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasiIso destroy error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus badan sertifikasi ISO',
            ], 500);
        }
    }

    public function active(): JsonResponse
    {
        try {
            $data = BadanSertifikasiIso::orderBy('namabiroiso', 'asc')->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasiIso active error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data badan sertifikasi ISO',
            ], 500);
        }
    }
}

