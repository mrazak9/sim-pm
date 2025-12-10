<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MsPengumuman;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MsPengumumanController extends Controller
{
    /**
     * Display a listing of pengumuman with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = MsPengumuman::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judulberita', 'ilike', "%{$search}%")
                    ->orWhere('isipengumuman', 'ilike', "%{$search}%");
            });
        }

        // Jenis filter
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Status filter (active/expired/all)
        if ($request->filled('status')) {
            $now = now()->toDateString();
            if ($request->status === 'active') {
                $query->where(function ($q) use ($now) {
                    $q->whereNull('tglexpired')
                        ->orWhere('tglexpired', '>=', $now);
                })->where(function ($q) use ($now) {
                    $q->whereNull('tglpost')
                        ->orWhere('tglpost', '<=', $now);
                });
            } elseif ($request->status === 'expired') {
                $query->where('tglexpired', '<', $now);
            }
        }

        // Order by tglpost desc
        $query->orderBy('tglpost', 'desc');

        $perPage = $request->input('per_page', 10);
        $data = $query->paginate($perPage);

        // Add computed attributes to each item
        foreach ($data->items() as $item) {
            $item->jenis_label = $item->jenis_label;
            $item->is_expired = $item->is_expired;
            $item->is_active = $item->is_active;
        }

        return response()->json($data);
    }

    /**
     * Store a newly created pengumuman
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'judulberita' => 'required|string|max:255',
            'jenis' => 'required|string|max:10',
            'isipengumuman' => 'nullable|string',
            'tglpost' => 'nullable|date',
            'tglexpired' => 'nullable|date',
        ]);

        try {
            $pengumuman = MsPengumuman::create([
                'judulberita' => $request->judulberita,
                'jenis' => $request->jenis,
                'isipengumuman' => $request->isipengumuman,
                'tglpost' => $request->tglpost,
                'tglexpired' => $request->tglexpired,
                't_username' => auth()->user()->name ?? 'system',
                't_updatetime' => now()->format('Y-m-d H:i:s'),
                't_ipaddress' => $request->ip(),
            ]);

            return response()->json([
                'message' => 'Pengumuman berhasil ditambahkan',
                'data' => $pengumuman
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan pengumuman: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified pengumuman
     */
    public function show($id): JsonResponse
    {
        $pengumuman = MsPengumuman::find($id);

        if (!$pengumuman) {
            return response()->json(['message' => 'Pengumuman tidak ditemukan'], 404);
        }

        $pengumuman->jenis_label = $pengumuman->jenis_label;
        $pengumuman->is_expired = $pengumuman->is_expired;
        $pengumuman->is_active = $pengumuman->is_active;

        return response()->json($pengumuman);
    }

    /**
     * Update the specified pengumuman
     */
    public function update(Request $request, $id): JsonResponse
    {
        $pengumuman = MsPengumuman::find($id);

        if (!$pengumuman) {
            return response()->json(['message' => 'Pengumuman tidak ditemukan'], 404);
        }

        $request->validate([
            'judulberita' => 'required|string|max:255',
            'jenis' => 'required|string|max:10',
            'isipengumuman' => 'nullable|string',
            'tglpost' => 'nullable|date',
            'tglexpired' => 'nullable|date',
        ]);

        try {
            $pengumuman->update([
                'judulberita' => $request->judulberita,
                'jenis' => $request->jenis,
                'isipengumuman' => $request->isipengumuman,
                'tglpost' => $request->tglpost,
                'tglexpired' => $request->tglexpired,
                't_username' => auth()->user()->name ?? 'system',
                't_updatetime' => now()->format('Y-m-d H:i:s'),
                't_ipaddress' => $request->ip(),
            ]);

            return response()->json([
                'message' => 'Pengumuman berhasil diperbarui',
                'data' => $pengumuman
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui pengumuman: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified pengumuman
     */
    public function destroy($id): JsonResponse
    {
        $pengumuman = MsPengumuman::find($id);

        if (!$pengumuman) {
            return response()->json(['message' => 'Pengumuman tidak ditemukan'], 404);
        }

        try {
            $pengumuman->delete();
            return response()->json(['message' => 'Pengumuman berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus pengumuman: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get jenis options for dropdown
     */
    public function getJenisOptions(): JsonResponse
    {
        $options = collect(MsPengumuman::jenisBerita())->map(function ($label, $value) {
            return ['value' => $value, 'label' => $label];
        })->values();

        return response()->json($options);
    }
}
