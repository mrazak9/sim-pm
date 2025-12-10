<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmStandar;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SmStandarController extends Controller
{
    /**
     * Display a listing of standar with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = SmStandar::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('namastandar', 'ilike', "%{$search}%");
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'id');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSorts = ['id', 'namastandar'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $perPage = $request->input('per_page', 10);
        $data = $query->paginate($perPage);

        return response()->json($data);
    }

    /**
     * Get all standar for dropdown
     */
    public function all(): JsonResponse
    {
        $data = SmStandar::orderBy('namastandar')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created standar
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'namastandar' => 'required|string|max:500',
        ]);

        try {
            $standar = SmStandar::create([
                'namastandar' => $request->namastandar,
            ]);

            return response()->json([
                'message' => 'Standar berhasil ditambahkan',
                'data' => $standar
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan standar: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified standar
     */
    public function show($id): JsonResponse
    {
        $standar = SmStandar::find($id);

        if (!$standar) {
            return response()->json(['message' => 'Standar tidak ditemukan'], 404);
        }

        return response()->json($standar);
    }

    /**
     * Update the specified standar
     */
    public function update(Request $request, $id): JsonResponse
    {
        $standar = SmStandar::find($id);

        if (!$standar) {
            return response()->json(['message' => 'Standar tidak ditemukan'], 404);
        }

        $request->validate([
            'namastandar' => 'required|string|max:500',
        ]);

        try {
            $standar->update([
                'namastandar' => $request->namastandar,
            ]);

            return response()->json([
                'message' => 'Standar berhasil diperbarui',
                'data' => $standar
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui standar: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified standar
     */
    public function destroy($id): JsonResponse
    {
        $standar = SmStandar::find($id);

        if (!$standar) {
            return response()->json(['message' => 'Standar tidak ditemukan'], 404);
        }

        try {
            $standar->delete();
            return response()->json(['message' => 'Standar berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus standar: ' . $e->getMessage()], 500);
        }
    }
}
