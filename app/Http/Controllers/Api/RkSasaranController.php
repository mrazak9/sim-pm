<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RkSasaran;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RkSasaranController extends Controller
{
    /**
     * Display a listing of sasaran kerja with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = RkSasaran::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kodesasaran', 'ilike', "%{$search}%")
                    ->orWhere('namasasaran', 'ilike', "%{$search}%")
                    ->orWhere('namarenstra', 'ilike', "%{$search}%");
            });
        }

        // Filter by renstra
        if ($request->filled('namarenstra')) {
            $query->where('namarenstra', $request->namarenstra);
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'kodesasaran');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSorts = ['kodesasaran', 'namasasaran', 'namarenstra'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $perPage = $request->input('per_page', 10);
        $data = $query->paginate($perPage);

        return response()->json($data);
    }

    /**
     * Get all sasaran kerja for dropdown
     */
    public function all(): JsonResponse
    {
        $data = RkSasaran::orderBy('kodesasaran')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created sasaran kerja
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kodesasaran' => 'required|string|max:50|unique:simmutu.mutu.rk_sasaran,kodesasaran',
            'namasasaran' => 'required|string|max:255',
            'namarenstra' => 'nullable|string|max:255',
        ], [
            'kodesasaran.unique' => 'Kode sasaran sudah digunakan',
        ]);

        try {
            $sasaran = RkSasaran::create([
                'kodesasaran' => $request->kodesasaran,
                'namasasaran' => $request->namasasaran,
                'namarenstra' => $request->namarenstra,
            ]);

            return response()->json([
                'message' => 'Sasaran kerja berhasil ditambahkan',
                'data' => $sasaran
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan sasaran kerja: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified sasaran kerja
     */
    public function show($kodesasaran): JsonResponse
    {
        $sasaran = RkSasaran::find($kodesasaran);

        if (!$sasaran) {
            return response()->json(['message' => 'Sasaran kerja tidak ditemukan'], 404);
        }

        return response()->json($sasaran);
    }

    /**
     * Update the specified sasaran kerja
     */
    public function update(Request $request, $kodesasaran): JsonResponse
    {
        $sasaran = RkSasaran::find($kodesasaran);

        if (!$sasaran) {
            return response()->json(['message' => 'Sasaran kerja tidak ditemukan'], 404);
        }

        $request->validate([
            'namasasaran' => 'required|string|max:255',
            'namarenstra' => 'nullable|string|max:255',
        ]);

        try {
            $sasaran->update([
                'namasasaran' => $request->namasasaran,
                'namarenstra' => $request->namarenstra,
            ]);

            return response()->json([
                'message' => 'Sasaran kerja berhasil diperbarui',
                'data' => $sasaran
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui sasaran kerja: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified sasaran kerja
     */
    public function destroy($kodesasaran): JsonResponse
    {
        $sasaran = RkSasaran::find($kodesasaran);

        if (!$sasaran) {
            return response()->json(['message' => 'Sasaran kerja tidak ditemukan'], 404);
        }

        try {
            $sasaran->delete();
            return response()->json(['message' => 'Sasaran kerja berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus sasaran kerja: ' . $e->getMessage()], 500);
        }
    }
}

