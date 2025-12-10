<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BadanSertifikasi;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BadanSertifikasiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = BadanSertifikasi::query();

            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('kodebiro', 'ILIKE', "%{$search}%")
                        ->orWhere('namabiro', 'ILIKE', "%{$search}%")
                        ->orWhere('kota', 'ILIKE', "%{$search}%")
                        ->orWhere('negara', 'ILIKE', "%{$search}%");
                });
            }

            $query->orderBy('namabiro', 'asc');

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
            Log::error('BadanSertifikasi index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data badan sertifikasi',
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'kodebiro' => 'required|string|max:10|unique:mutu.ms_biro,kodebiro',
                'namabiro' => 'required|string|max:100',
                'alamat' => 'nullable|string|max:255',
                'kota' => 'nullable|string|max:50',
                'negara' => 'nullable|string|max:50',
                'telp' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
            ]);

            $validated['t_username'] = Auth::user()->username ?? 'system';
            $validated['t_ipaddress'] = $request->ip();
            $validated['t_updatetime'] = now();

            $badan = BadanSertifikasi::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Badan sertifikasi berhasil ditambahkan',
                'data' => $badan,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasi store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan badan sertifikasi',
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $badan = BadanSertifikasi::where('kodebiro', $id)->first();

            if (!$badan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Badan sertifikasi tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $badan,
            ]);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasi show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data badan sertifikasi',
            ], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $badan = BadanSertifikasi::where('kodebiro', $id)->first();

            if (!$badan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Badan sertifikasi tidak ditemukan',
                ], 404);
            }

            $validated = $request->validate([
                'namabiro' => 'required|string|max:100',
                'alamat' => 'nullable|string|max:255',
                'kota' => 'nullable|string|max:50',
                'negara' => 'nullable|string|max:50',
                'telp' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
            ]);

            $validated['t_username'] = Auth::user()->username ?? 'system';
            $validated['t_ipaddress'] = $request->ip();
            $validated['t_updatetime'] = now();

            $badan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Badan sertifikasi berhasil diupdate',
                'data' => $badan->fresh(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasi update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate badan sertifikasi',
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $badan = BadanSertifikasi::where('kodebiro', $id)->first();

            if (!$badan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Badan sertifikasi tidak ditemukan',
                ], 404);
            }

            $badan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Badan sertifikasi berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasi destroy error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus badan sertifikasi',
            ], 500);
        }
    }

    public function active(): JsonResponse
    {
        try {
            $data = BadanSertifikasi::orderBy('namabiro', 'asc')->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('BadanSertifikasi active error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data badan sertifikasi',
            ], 500);
        }
    }
}
