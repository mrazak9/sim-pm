<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BorangSyncLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BorangSyncController extends Controller
{
    /**
     * Get sync logs
     */
    public function index(Request $request)
    {
        try {
            $query = BorangSyncLog::query();

            // Filter by periode
            if ($request->has('periodebanpt')) {
                $query->byPeriode($request->periodebanpt);
            }

            // Filter by unit
            if ($request->has('kodeunit')) {
                $query->byUnit($request->kodeunit);
            }

            // Filter by status
            if ($request->has('status')) {
                $query->byStatus($request->status);
            }

            // Filter by sync type
            if ($request->has('sync_type')) {
                $query->bySyncType($request->sync_type);
            }

            // Filter recent
            $days = $request->integer('recent_days', 7);
            if ($days > 0) {
                $query->recent($days);
            }

            $limit = $request->integer('limit', 50);
            $logs = $query->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $logs,
                'count' => $logs->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get sync logs', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sync logs',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get sync log tertentu
     */
    public function show(Request $request, int $id)
    {
        try {
            $log = BorangSyncLog::find($id);

            if (!$log) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sync log tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $log,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get sync log', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sync log',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get latest sync log untuk periode dan unit
     */
    public function getLatest(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'nullable|string|max:10',
                'kodebanpt' => 'nullable|string|max:7',
            ]);

            $log = BorangSyncLog::getLatestSync(
                $validated['periodebanpt'],
                $validated['kodeunit'] ?? null,
                $validated['kodebanpt'] ?? null
            );

            if (!$log) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sync log tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $log,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get latest sync log', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sync log terbaru',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get sync statistics untuk periode
     */
    public function getStatistics(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
            ]);

            $stats = BorangSyncLog::getSyncStatistics($validated['periodebanpt']);

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get sync statistics', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik sync',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get sync logs untuk periode dan unit
     */
    public function getByPeriodeAndUnit(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'kodeunit' => 'nullable|string|max:10',
                'limit' => 'nullable|integer|min:1|max:100',
            ]);

            $logs = BorangSyncLog::getSyncLogs(
                $validated['periodebanpt'],
                $validated['kodeunit'] ?? null,
                $validated['limit'] ?? 50
            );

            return response()->json([
                'success' => true,
                'data' => $logs,
                'count' => $logs->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get sync logs by periode and unit', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sync logs',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get available sync types
     */
    public function getSyncTypes(Request $request)
    {
        try {
            $types = BorangSyncLog::getAvailableSyncTypes();

            return response()->json([
                'success' => true,
                'data' => $types,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get sync types', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil tipe sync',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get available statuses
     */
    public function getStatuses(Request $request)
    {
        try {
            $statuses = BorangSyncLog::getAvailableStatuses();

            return response()->json([
                'success' => true,
                'data' => $statuses,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get statuses', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get successful syncs
     */
    public function getSuccessful(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'limit' => 'nullable|integer|min:1|max:100',
            ]);

            $logs = BorangSyncLog::byPeriode($validated['periodebanpt'])
                ->successful()
                ->orderBy('created_at', 'desc')
                ->limit($validated['limit'] ?? 50)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $logs,
                'count' => $logs->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get successful syncs', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sync yang berhasil',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get failed syncs
     */
    public function getFailed(Request $request)
    {
        try {
            $validated = $request->validate([
                'periodebanpt' => 'required|string|max:10',
                'limit' => 'nullable|integer|min:1|max:100',
            ]);

            $logs = BorangSyncLog::byPeriode($validated['periodebanpt'])
                ->failed()
                ->orderBy('created_at', 'desc')
                ->limit($validated['limit'] ?? 50)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $logs,
                'count' => $logs->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get failed syncs', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sync yang gagal',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
