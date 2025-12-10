<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RkProgramRenstra;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RkProgramRenstraController extends Controller
{
    /**
     * Display a listing of rencana strategis with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = RkProgramRenstra::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'ilike', "%{$search}%")
                    ->orWhere('namarenstra', 'ilike', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'kode');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSorts = ['id', 'kode', 'namarenstra'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $perPage = $request->input('per_page', 10);
        $data = $query->paginate($perPage);

        return response()->json($data);
    }

    /**
     * Get all rencana strategis for dropdown
     */
    public function all(): JsonResponse
    {
        $data = RkProgramRenstra::orderBy('kode')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created rencana strategis
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kode' => 'required|string|max:50',
            'namarenstra' => 'required|string|max:255',
        ]);

        try {
            $renstra = RkProgramRenstra::create([
                'kode' => $request->kode,
                'namarenstra' => $request->namarenstra,
            ]);

            return response()->json([
                'message' => 'Rencana strategis berhasil ditambahkan',
                'data' => $renstra
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan rencana strategis: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified rencana strategis
     */
    public function show($id): JsonResponse
    {
        $renstra = RkProgramRenstra::find($id);

        if (!$renstra) {
            return response()->json(['message' => 'Rencana strategis tidak ditemukan'], 404);
        }

        return response()->json($renstra);
    }

    /**
     * Update the specified rencana strategis
     */
    public function update(Request $request, $id): JsonResponse
    {
        $renstra = RkProgramRenstra::find($id);

        if (!$renstra) {
            return response()->json(['message' => 'Rencana strategis tidak ditemukan'], 404);
        }

        $request->validate([
            'kode' => 'required|string|max:50',
            'namarenstra' => 'required|string|max:255',
        ]);

        try {
            $renstra->update([
                'kode' => $request->kode,
                'namarenstra' => $request->namarenstra,
            ]);

            return response()->json([
                'message' => 'Rencana strategis berhasil diperbarui',
                'data' => $renstra
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui rencana strategis: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified rencana strategis
     */
    public function destroy($id): JsonResponse
    {
        $renstra = RkProgramRenstra::find($id);

        if (!$renstra) {
            return response()->json(['message' => 'Rencana strategis tidak ditemukan'], 404);
        }

        try {
            $renstra->delete();
            return response()->json(['message' => 'Rencana strategis berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus rencana strategis: ' . $e->getMessage()], 500);
        }
    }
}
