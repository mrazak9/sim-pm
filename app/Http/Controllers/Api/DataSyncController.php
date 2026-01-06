<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataSyncLog;
use App\Models\PengisianButir;
use App\Services\ButirDataSyncService;
use App\Services\ButirDataProviderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataSyncController extends Controller
{
    protected \App\Services\DataSyncService $dataSyncService;

    public function __construct(\App\Services\DataSyncService $dataSyncService)
    {
        $this->dataSyncService = $dataSyncService;
    }

    /**
     * Sync data from external source to local database.
     */
    public function syncData(string $id): JsonResponse
    {
        try {
            // Load pengisian butir with relationships
            $pengisian = PengisianButir::with(['butirAkreditasi', 'periodeAkreditasi', 'picUser'])
                ->findOrFail($id);

            // Validate user is PIC of this butir
            $user = Auth::user();
            if ($pengisian->pic_user_id !== $user->id && !$user->hasRole(['admin', 'super-admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk sync data butir ini',
                ], 403);
            }

            // Validate periode is not expired
            $periode = $pengisian->periodeAkreditasi;
            if ($periode->deadline_pengumpulan && $periode->deadline_pengumpulan->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode akreditasi sudah berakhir. Sync data tidak dapat dilakukan.',
                ], 422);
            }

            // Validate pengisian is not approved
            if ($pengisian->status === 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengisian butir sudah disetujui. Sync data tidak dapat dilakukan.',
                ], 422);
            }

            // Validate butir has data source enabled
            $butir = $pengisian->butirAkreditasi;
            if (!$butir->hasDataSource()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data source tidak diaktifkan untuk butir ini',
                ], 422);
            }

            // Perform sync
            $result = $this->dataSyncService->syncData($pengisian);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['error'] ?? 'Gagal sync data',
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => [
                    'synced_count' => $result['synced_count'],
                    'sync_at' => now()->toDateTimeString(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal sync data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sync logs for pengisian butir.
     */
    public function getSyncLogs(string $id): JsonResponse
    {
        try {
            $logs = DataSyncLog::with('syncedBy:id,name,email')
                ->where('pengisian_butir_id', $id)
                ->orderBy('sync_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($log) {
                    return [
                        'id' => $log->id,
                        'data_source_type' => $log->data_source_type,
                        'sync_at' => $log->sync_at->toDateTimeString(),
                        'synced_by' => [
                            'id' => $log->syncedBy->id ?? null,
                            'name' => $log->syncedBy->name ?? 'Unknown',
                            'email' => $log->syncedBy->email ?? null,
                        ],
                        'records_fetched' => $log->records_fetched,
                        'records_inserted' => $log->records_inserted,
                        'records_updated' => $log->records_updated,
                        'records_unchanged' => $log->records_unchanged,
                        'status' => $log->status,
                        'error_message' => $log->error_message,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Sync logs berhasil diambil',
                'data' => $logs,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil sync logs',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Preview sync data without saving.
     */
    public function previewSync(string $id): JsonResponse
    {
        try {
            // Load pengisian butir with relationships
            $pengisian = PengisianButir::with(['butirAkreditasi', 'periodeAkreditasi'])
                ->findOrFail($id);

            $butir = $pengisian->butirAkreditasi;

            // Validate data source is enabled
            if (!$butir->hasDataSource()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data source tidak diaktifkan untuk butir ini',
                ], 422);
            }

            // Get preview data
            $result = $this->dataSyncService->previewData($butir);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['error'] ?? 'Gagal preview data',
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Preview data berhasil diambil',
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil preview data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
