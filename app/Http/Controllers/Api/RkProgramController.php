<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RkProgram;
use App\Models\RkProgramRenstra;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class RkProgramController extends Controller
{
    /**
     * Display a listing of program with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = RkProgram::query()
            ->leftJoin('mutu.rk_programrenstra', 'mutu.rk_program.koderenstra', '=', 'mutu.rk_programrenstra.id')
            ->leftJoin('mutu.rk_sasaran', 'mutu.rk_program.kodesasaran', '=', 'mutu.rk_sasaran.kodesasaran')
            ->select(
                'mutu.rk_program.*',
                'mutu.rk_programrenstra.namarenstra',
                'mutu.rk_programrenstra.kode as koderenstra_display',
                'mutu.rk_sasaran.namasasaran'
            );

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mutu.rk_program.kodeprogram', 'ilike', "%{$search}%")
                    ->orWhere('mutu.rk_program.namaprogram', 'ilike', "%{$search}%")
                    ->orWhere('mutu.rk_programrenstra.namarenstra', 'ilike', "%{$search}%")
                    ->orWhere('mutu.rk_sasaran.namasasaran', 'ilike', "%{$search}%");
            });
        }

        // Filter by renstra
        if ($request->filled('koderenstra')) {
            $query->where('mutu.rk_program.koderenstra', $request->koderenstra);
        }

        // Filter by sasaran
        if ($request->filled('kodesasaran')) {
            $query->where('mutu.rk_program.kodesasaran', $request->kodesasaran);
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'kodeprogram');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSorts = ['kodeprogram', 'namaprogram', 'namarenstra', 'namasasaran'];
        if (in_array($sortBy, $allowedSorts)) {
            if ($sortBy === 'namarenstra') {
                $query->orderBy('mutu.rk_programrenstra.namarenstra', $sortDir === 'desc' ? 'desc' : 'asc');
            } elseif ($sortBy === 'namasasaran') {
                $query->orderBy('mutu.rk_sasaran.namasasaran', $sortDir === 'desc' ? 'desc' : 'asc');
            } else {
                $query->orderBy('mutu.rk_program.' . $sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
            }
        }

        $perPage = $request->input('per_page', 10);
        $data = $query->paginate($perPage);

        return response()->json($data);
    }

    /**
     * Get all program for dropdown
     */
    public function all(): JsonResponse
    {
        $data = RkProgram::orderBy('kodeprogram')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created program
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kodeprogram' => 'required|string|max:50|unique:simmutu.mutu.rk_program,kodeprogram',
            'namaprogram' => 'required|string|max:255',
            'kodesasaran' => 'nullable|string|max:50',
            'koderenstra' => 'nullable|integer',
        ], [
            'kodeprogram.unique' => 'Kode program sudah digunakan',
        ]);

        try {
            $program = RkProgram::create([
                'kodeprogram' => $request->kodeprogram,
                'namaprogram' => $request->namaprogram,
                'kodesasaran' => $request->kodesasaran,
                'koderenstra' => $request->koderenstra,
            ]);

            return response()->json([
                'message' => 'Program berhasil ditambahkan',
                'data' => $program
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan program: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified program
     */
    public function show($kodeprogram): JsonResponse
    {
        $program = RkProgram::with(['renstra', 'sasaran'])->find($kodeprogram);

        if (!$program) {
            return response()->json(['message' => 'Program tidak ditemukan'], 404);
        }

        return response()->json($program);
    }

    /**
     * Update the specified program
     */
    public function update(Request $request, $kodeprogram): JsonResponse
    {
        $program = RkProgram::find($kodeprogram);

        if (!$program) {
            return response()->json(['message' => 'Program tidak ditemukan'], 404);
        }

        $request->validate([
            'namaprogram' => 'required|string|max:255',
            'kodesasaran' => 'nullable|string|max:50',
            'koderenstra' => 'nullable|integer',
        ]);

        try {
            $program->update([
                'namaprogram' => $request->namaprogram,
                'kodesasaran' => $request->kodesasaran,
                'koderenstra' => $request->koderenstra,
            ]);

            return response()->json([
                'message' => 'Program berhasil diperbarui',
                'data' => $program
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui program: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified program
     */
    public function destroy($kodeprogram): JsonResponse
    {
        $program = RkProgram::find($kodeprogram);

        if (!$program) {
            return response()->json(['message' => 'Program tidak ditemukan'], 404);
        }

        try {
            $program->delete();
            return response()->json(['message' => 'Program berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus program: ' . $e->getMessage()], 500);
        }
    }
}

