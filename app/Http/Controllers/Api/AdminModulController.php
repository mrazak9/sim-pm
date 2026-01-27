<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminModulController extends Controller
{
    /**
     * Get all modul (no pagination - simple master data)
     */
    public function index(Request $request)
    {
        try {
            $sortBy = $request->get('sort_by', 'kodemodul');
            $sortOrder = $request->get('sort_order', 'asc');

            $data = DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->select(['kodemodul', 'namamodul'])
                ->orderBy($sortBy, $sortOrder)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch modul', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data modul',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Create new modul
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'kodemodul' => 'required|string|max:15',
                'namamodul' => 'required|string|max:50',
            ]);

            // Check if kodemodul already exists
            $exists = DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->where('kodemodul', $request->kodemodul)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode modul sudah digunakan',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->insert([
                    'kodemodul' => $request->kodemodul,
                    'namamodul' => $request->namamodul,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Modul berhasil ditambahkan',
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create modul', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan modul',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Update modul
     */
    public function update(Request $request, $kodemodul)
    {
        try {
            $request->validate([
                'namamodul' => 'required|string|max:50',
            ]);

            $exists = DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->where('kodemodul', $kodemodul)
                ->exists();

            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Modul tidak ditemukan',
                ], 404);
            }

            DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->where('kodemodul', $kodemodul)
                ->update([
                    'namamodul' => $request->namamodul,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Modul berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update modul', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate modul',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete modul
     */
    public function destroy($kodemodul)
    {
        try {
            $exists = DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->where('kodemodul', $kodemodul)
                ->exists();

            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Modul tidak ditemukan',
                ], 404);
            }

            DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->where('kodemodul', $kodemodul)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Modul berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete modul', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus modul',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

