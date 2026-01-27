<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LvProgpend;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LvProgpendController extends Controller
{
    /**
     * Display a listing of program pendidikan with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = LvProgpend::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('program', 'ilike', "%{$search}%")
                    ->orWhere('namaprogram', 'ilike', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'program');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSorts = ['program', 'namaprogram'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $perPage = $request->input('per_page', 10);
        $data = $query->paginate($perPage);

        return response()->json($data);
    }

    /**
     * Get all program pendidikan for dropdown
     */
    public function all(): JsonResponse
    {
        $data = LvProgpend::orderBy('namaprogram')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created program pendidikan
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'program' => 'required|string|max:5|unique:simmutu.mutu.lv_progpend,program',
            'namaprogram' => 'required|string|max:100',
        ], [
            'program.unique' => 'Kode program sudah digunakan',
        ]);

        try {
            $progpend = LvProgpend::create([
                'program' => strtoupper($request->program),
                'namaprogram' => $request->namaprogram,
            ]);

            return response()->json([
                'message' => 'Program pendidikan berhasil ditambahkan',
                'data' => $progpend
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan program pendidikan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified program pendidikan
     */
    public function show($program): JsonResponse
    {
        $progpend = LvProgpend::find($program);

        if (!$progpend) {
            return response()->json(['message' => 'Program pendidikan tidak ditemukan'], 404);
        }

        return response()->json($progpend);
    }

    /**
     * Update the specified program pendidikan
     */
    public function update(Request $request, $program): JsonResponse
    {
        $progpend = LvProgpend::find($program);

        if (!$progpend) {
            return response()->json(['message' => 'Program pendidikan tidak ditemukan'], 404);
        }

        $request->validate([
            'namaprogram' => 'required|string|max:100',
        ]);

        try {
            $progpend->update([
                'namaprogram' => $request->namaprogram,
            ]);

            return response()->json([
                'message' => 'Program pendidikan berhasil diperbarui',
                'data' => $progpend
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui program pendidikan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified program pendidikan
     */
    public function destroy($program): JsonResponse
    {
        $progpend = LvProgpend::find($program);

        if (!$progpend) {
            return response()->json(['message' => 'Program pendidikan tidak ditemukan'], 404);
        }

        try {
            $progpend->delete();
            return response()->json(['message' => 'Program pendidikan berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus program pendidikan: ' . $e->getMessage()], 500);
        }
    }
}

