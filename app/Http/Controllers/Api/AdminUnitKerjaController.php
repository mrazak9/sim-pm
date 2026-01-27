<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminUnitKerjaController extends Controller
{
    /**
     * Get unit kerja list with hierarchy (nested set model)
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $page = $request->get('page', 1);
            $search = $request->get('search');
            $sortBy = $request->get('sort_by', 'infoleft');
            $sortOrder = $request->get('sort_order', 'asc');

            $query = DB::connection('simmutu')
                ->table('gate.ms_unit')
                ->select([
                    'kodeunit',
                    'namaunit',
                    'level',
                    'infoleft',
                    'inforight',
                    'kodeurutan',
                    'kodeunitparent'
                ]);

            // Search filter
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kodeunit', 'LIKE', "%{$search}%")
                        ->orWhere('namaunit', 'LIKE', "%{$search}%");
                });
            }

            // Get total count
            $total = $query->count();

            // Apply sorting
            $query->orderBy($sortBy, $sortOrder);

            // Apply pagination
            $offset = ($page - 1) * $perPage;
            $data = $query
                ->offset($offset)
                ->limit($perPage)
                ->get();

            // Format data with hierarchy info
            $formattedData = $data->map(function ($item) {
                return [
                    'kodeunit' => $item->kodeunit,
                    'namaunit' => $item->namaunit,
                    'level' => $item->level ?? 0,
                    'infoleft' => $item->infoleft,
                    'inforight' => $item->inforight,
                    'kodeurutan' => $item->kodeurutan,
                    'kodeunitparent' => $item->kodeunitparent,
                    'indent' => ($item->level ?? 0) * 15,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'meta' => [
                    'current_page' => (int) $page,
                    'per_page' => (int) $perPage,
                    'total' => $total,
                    'last_page' => $total > 0 ? (int) ceil($total / $perPage) : 1,
                    'from' => $total > 0 ? $offset + 1 : 0,
                    'to' => min($offset + $perPage, $total),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch unit kerja', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data unit kerja',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get single unit kerja
     */
    public function show($kodeunit)
    {
        try {
            $unit = DB::connection('simmutu')
                ->table('gate.ms_unit')
                ->where('kodeunit', $kodeunit)
                ->first();

            if (!$unit) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unit kerja tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'kodeunit' => $unit->kodeunit,
                    'namaunit' => $unit->namaunit,
                    'level' => $unit->level,
                    'infoleft' => $unit->infoleft,
                    'inforight' => $unit->inforight,
                    'kodeurutan' => $unit->kodeurutan,
                    'kodeunitparent' => $unit->kodeunitparent,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch unit kerja', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data unit kerja',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Update unit kerja
     */
    public function update(Request $request, $kodeunit)
    {
        try {
            $request->validate([
                'namaunit' => 'required|string|max:255',
            ]);

            $unit = DB::connection('simmutu')
                ->table('gate.ms_unit')
                ->where('kodeunit', $kodeunit)
                ->first();

            if (!$unit) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unit kerja tidak ditemukan',
                ], 404);
            }

            DB::connection('simmutu')
                ->table('gate.ms_unit')
                ->where('kodeunit', $kodeunit)
                ->update([
                    'namaunit' => $request->namaunit,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Unit kerja berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update unit kerja', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate unit kerja',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

