<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UnitKerjaController;
use App\Http\Controllers\Api\ProgramStudiController;
use App\Http\Controllers\Api\JabatanController;
use App\Http\Controllers\Api\TahunAkademikController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\IKUController;
use App\Http\Controllers\Api\IKUTargetController;
use App\Http\Controllers\Api\IKUProgressController;
use App\Http\Controllers\Api\PeriodeAkreditasiController;
use App\Http\Controllers\Api\InstrumenAkreditasiController;
use App\Http\Controllers\Api\ButirAkreditasiController;
use App\Http\Controllers\Api\ButirTemplateController;
use App\Http\Controllers\Api\PengisianButirController;
use App\Http\Controllers\Api\ButirCommentController;
use App\Http\Controllers\Api\ButirDataController;
use App\Http\Controllers\Api\ButirMappingController;
use App\Http\Controllers\Api\DataSyncController;
use App\Http\Controllers\Api\DataSourceController;
use App\Http\Controllers\Api\DataSourceMappingController;
use App\Http\Controllers\Api\DokumenAkreditasiController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\DocumentCategoryController;
use App\Http\Controllers\Api\AuditPlanController;
use App\Http\Controllers\Api\AuditScheduleController;
use App\Http\Controllers\Api\AuditFindingController;
use App\Http\Controllers\Api\RTLController;
use App\Http\Controllers\Api\SpmiStandardController;
use App\Http\Controllers\Api\SpmiIndicatorController;
use App\Http\Controllers\Api\SpmiMonitoringController;
use App\Http\Controllers\Api\RTMController;
use App\Http\Controllers\Api\RTMActionItemController;
use App\Http\Controllers\Api\SurveyController;
use App\Http\Controllers\Api\SurveyQuestionController;
use App\Http\Controllers\Api\SurveyResponseController;
use App\Http\Controllers\Api\UsulanDokumenController;
use App\Http\Controllers\Api\ManajemenRepresentatifController;
use App\Http\Controllers\Api\JenisDokumenController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\BadanSertifikasiController;
use App\Http\Controllers\Api\BadanSertifikasiIsoController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\UserLoginHistoryController;
use App\Http\Controllers\Api\AdminUnitKerjaController;
use App\Http\Controllers\Api\AdminModulController;
use App\Http\Controllers\Api\AdminMenuController;
use App\Http\Controllers\Api\BorangController;
use App\Http\Controllers\Api\BorangMappingController;
use App\Http\Controllers\Api\BorangSyncController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public settings (no auth required)
Route::get('/settings/public', [SettingController::class, 'public']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/student-body', [DashboardController::class, 'studentBody']);
    Route::get('/dashboard/mahasiswa-asal', [DashboardController::class, 'mahasiswaAsal']);
    Route::get('/dashboard/mahasiswa-baru-fakultas', [DashboardController::class, 'mahasiswaBaruFakultas']);
    Route::get('/dashboard/mahasiswa-baru-prodi', [DashboardController::class, 'mahasiswaBaruProdi']);
    Route::get('/dashboard/lulusan-fakultas', [DashboardController::class, 'lulusanFakultas']);
    Route::get('/dashboard/lulusan-prodi', [DashboardController::class, 'lulusanProdi']);
    Route::get('/dashboard/dosen', [DashboardController::class, 'dosen']);
    Route::get('/dashboard/tendik', [App\Http\Controllers\Api\DashboardTendikController::class, 'index']);
    Route::get('/dashboard/test-sdm', [DashboardController::class, 'testSdmConnection']);

    // Admin Dashboard Routes
    Route::get('/admin/login-statistics/debug', [AdminDashboardController::class, 'debugLoginStatistics']);
    Route::get('/admin/login-statistics', [AdminDashboardController::class, 'loginStatistics']);
    Route::get('/admin/login-time-distribution', [AdminDashboardController::class, 'loginTimeDistribution']);
    Route::get('/admin/browser-statistics', [AdminDashboardController::class, 'browserStatistics']);
    Route::get('/admin/user-roles', [AdminDashboardController::class, 'getUserRoles']);
    Route::post('/admin/change-role', [AdminDashboardController::class, 'changeRole']);

    // Admin Role Management Routes
    Route::prefix('admin/roles')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\AdminRoleController::class, 'index']);
        Route::get('/{koderole}', [App\Http\Controllers\Api\AdminRoleController::class, 'show']);
        Route::post('/', [App\Http\Controllers\Api\AdminRoleController::class, 'store']);
        Route::put('/{koderole}', [App\Http\Controllers\Api\AdminRoleController::class, 'update']);
        Route::delete('/{koderole}', [App\Http\Controllers\Api\AdminRoleController::class, 'destroy']);
    });

    // Admin User Management Routes
    Route::prefix('admin/users')->group(function () {
        // Debug endpoint
        Route::get('/debug', function () {
            try {
                $users = \App\Models\LegacyUser::limit(5)->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Debug endpoint',
                    'count' => $users->count(),
                    'data' => $users->toArray()
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ], 500);
            }
        });

        Route::get('/', [App\Http\Controllers\Api\AdminUserController::class, 'index']);
        Route::get('/available-roles', [App\Http\Controllers\Api\AdminUserController::class, 'getAvailableRoles']);
        Route::get('/{userid}', [App\Http\Controllers\Api\AdminUserController::class, 'show']);
        Route::post('/', [App\Http\Controllers\Api\AdminUserController::class, 'store']);
        Route::put('/{userid}', [App\Http\Controllers\Api\AdminUserController::class, 'update']);
        Route::delete('/{userid}', [App\Http\Controllers\Api\AdminUserController::class, 'destroy']);
        Route::get('/{userid}/roles', [App\Http\Controllers\Api\AdminUserController::class, 'getUserRoles']);
        Route::post('/{userid}/roles', [App\Http\Controllers\Api\AdminUserController::class, 'assignRole']);
        Route::delete('/{userid}/roles', [App\Http\Controllers\Api\AdminUserController::class, 'removeRole']);
    });

    // Master Data Routes

    // Unit Kerja Routes
    Route::get('unit-kerja/active', [UnitKerjaController::class, 'active']);
    Route::get('unit-kerja/by-jenis', [UnitKerjaController::class, 'byJenis']);
    Route::get('unit-kerja/roots', [UnitKerjaController::class, 'roots']);
    Route::get('unit-kerja/children/{parentId}', [UnitKerjaController::class, 'children']);
    Route::get('unit-kerja/statistics', [UnitKerjaController::class, 'statistics']);
    Route::post('unit-kerja/{id}/toggle-active', [UnitKerjaController::class, 'toggleActive']);
    Route::apiResource('unit-kerja', UnitKerjaController::class);

    // Program Studi Routes
    Route::get('program-studi/active', [ProgramStudiController::class, 'active']);
    Route::get('program-studi/by-jenjang', [ProgramStudiController::class, 'byJenjang']);
    Route::get('program-studi/by-unit-kerja', [ProgramStudiController::class, 'byUnitKerja']);
    Route::get('program-studi/by-akreditasi', [ProgramStudiController::class, 'byAkreditasi']);
    Route::get('program-studi/statistics', [ProgramStudiController::class, 'statistics']);
    Route::post('program-studi/{id}/toggle-active', [ProgramStudiController::class, 'toggleActive']);
    Route::apiResource('program-studi', ProgramStudiController::class);

    // Jabatan Routes
    Route::get('jabatan/active', [JabatanController::class, 'active']);
    Route::get('jabatan/by-kategori', [JabatanController::class, 'byKategori']);
    Route::get('jabatan/by-level', [JabatanController::class, 'byLevel']);
    Route::get('jabatan/categories', [JabatanController::class, 'categories']);
    Route::get('jabatan/statistics', [JabatanController::class, 'statistics']);
    Route::post('jabatan/{id}/toggle-active', [JabatanController::class, 'toggleActive']);
    Route::apiResource('jabatan', JabatanController::class);

    // Tahun Akademik Routes
    Route::get('tahun-akademik/active', [TahunAkademikController::class, 'active']);
    Route::get('tahun-akademik/current', [TahunAkademikController::class, 'current']);
    Route::get('tahun-akademik/upcoming', [TahunAkademikController::class, 'upcoming']);
    Route::get('tahun-akademik/by-semester', [TahunAkademikController::class, 'bySemester']);
    Route::get('tahun-akademik/statistics', [TahunAkademikController::class, 'statistics']);
    Route::post('tahun-akademik/{id}/toggle-active', [TahunAkademikController::class, 'toggleActive']);
    Route::apiResource('tahun-akademik', TahunAkademikController::class);

    // User Management Routes
    Route::get('users/statistics', [UserController::class, 'statistics']);
    Route::get('users/legacy-roles', [UserController::class, 'roles']); // Legacy roles
    Route::get('users/unit-kerjas', [UserController::class, 'unitKerjas']); // Unit kerja for dropdown
    Route::apiResource('users', UserController::class);
    Route::post('users/{id}/assign-roles', [UserController::class, 'assignRoles']);
    Route::post('users/{id}/assign-permissions', [UserController::class, 'assignPermissions']);

    // Role & Permission Routes
    Route::get('roles', [RoleController::class, 'index']);
    Route::get('roles/{id}', [RoleController::class, 'show']);
    Route::get('permissions', [PermissionController::class, 'index']);
    Route::get('permissions/{id}', [PermissionController::class, 'show']);

    // IKU Management Routes
    Route::get('iku/statistics', [IKUController::class, 'statistics']);
    Route::get('iku/categories', [IKUController::class, 'categories']);
    Route::get('iku/export/excel', [IKUController::class, 'exportExcel']);
    Route::get('iku/export/pdf', [IKUController::class, 'exportPDF']);
    Route::post('iku/{id}/toggle-active', [IKUController::class, 'toggleActive']);
    Route::apiResource('iku', IKUController::class);

    // IKU Target Routes
    Route::get('iku-targets/dashboard-statistics', [IKUTargetController::class, 'dashboardStatistics']);
    Route::get('iku-targets/need-attention', [IKUTargetController::class, 'needAttention']);
    Route::get('iku-targets/by-status', [IKUTargetController::class, 'byStatus']);
    Route::get('iku-targets/export/excel', [IKUTargetController::class, 'exportExcel']);
    Route::get('iku-targets/export/pdf', [IKUTargetController::class, 'exportPDF']);
    Route::get('iku-targets/{id}/statistics', [IKUTargetController::class, 'statistics']);
    Route::get('iku-targets/{id}/check-risk', [IKUTargetController::class, 'checkRisk']);
    Route::apiResource('iku-targets', IKUTargetController::class);

    // IKU Progress Routes
    Route::get('iku-progress/statistics', [IKUProgressController::class, 'statistics']);
    Route::get('iku-progress/recent', [IKUProgressController::class, 'recent']);
    Route::get('iku-progress/{id}/download', [IKUProgressController::class, 'downloadDocument']);
    Route::get('iku-progress/target/{targetId}/summary', [IKUProgressController::class, 'summaryByTarget']);
    Route::get('iku-progress/target/{targetId}/trend', [IKUProgressController::class, 'trend']);
    Route::apiResource('iku-progress', IKUProgressController::class);

    // Akreditasi Module Routes

    // Instrumen Akreditasi Routes
    Route::get('instrumen-akreditasi/active', [InstrumenAkreditasiController::class, 'active']);
    Route::get('instrumen-akreditasi/statistics', [InstrumenAkreditasiController::class, 'statistics']);
    Route::post('instrumen-akreditasi/{id}/toggle-active', [InstrumenAkreditasiController::class, 'toggleActive']);
    Route::apiResource('instrumen-akreditasi', InstrumenAkreditasiController::class);

    // Periode Akreditasi Routes
    // Static routes MUST be defined BEFORE dynamic routes with {id} parameter
    Route::get('periode-akreditasi/template-count', [PeriodeAkreditasiController::class, 'getTemplateCount']);
    Route::get('periode-akreditasi/{id}/dashboard', [PeriodeAkreditasiController::class, 'dashboard']);
    Route::get('periode-akreditasi/{id}/statistics', [PeriodeAkreditasiController::class, 'statistics']);
    Route::get('periode-akreditasi/{id}/gap-analysis', [PeriodeAkreditasiController::class, 'gapAnalysis']);
    Route::get('periode-akreditasi/{id}/scoring-simulation', [PeriodeAkreditasiController::class, 'scoringSimulation']);
    Route::get('periode-akreditasi/{id}/export/pdf', [PeriodeAkreditasiController::class, 'exportPDF']);
    Route::get('periode-akreditasi/{id}/export/excel', [PeriodeAkreditasiController::class, 'exportExcel']);
    Route::post('periode-akreditasi/{id}/copy-butir-from-template', [PeriodeAkreditasiController::class, 'copyButirFromTemplate']);
    Route::post('periode-akreditasi/{id}/copy-butir-from-periode', [PeriodeAkreditasiController::class, 'copyButirFromPeriode']);
    Route::post('periode-akreditasi/{id}/add-butir', [PeriodeAkreditasiController::class, 'addButir']);
    Route::post('periode-akreditasi/{id}/add-multiple-butir', [PeriodeAkreditasiController::class, 'addMultipleButir']);
    Route::get('periode-akreditasi/{id}/butir-count', [PeriodeAkreditasiController::class, 'getButirCount']);

    // Pivot Table Routes - Periode Butir Management
    Route::get('periode-akreditasi/{id}/butirs', [PeriodeAkreditasiController::class, 'getButirs']);
    Route::post('periode-akreditasi/{id}/butirs', [PeriodeAkreditasiController::class, 'importButir']);
    Route::put('periode-akreditasi/{id}/butirs/reorder', [PeriodeAkreditasiController::class, 'reorderButir']);
    Route::patch('periode-akreditasi/{id}/butirs/{butirId}/toggle', [PeriodeAkreditasiController::class, 'toggleButirActive']);
    Route::delete('periode-akreditasi/{id}/butirs/{butirId}', [PeriodeAkreditasiController::class, 'removeButir']);

    Route::apiResource('periode-akreditasi', PeriodeAkreditasiController::class);

    // Butir Akreditasi Routes
    Route::get('butir-akreditasi/by-kategori', [ButirAkreditasiController::class, 'byKategori']);
    Route::get('butir-akreditasi/instrumen', [ButirAkreditasiController::class, 'instrumen']);
    Route::get('butir-akreditasi/kategori', [ButirAkreditasiController::class, 'kategori']);
    Route::apiResource('butir-akreditasi', ButirAkreditasiController::class);

    // Butir Template Management Routes
    Route::get('butir-templates', [ButirTemplateController::class, 'index']);
    Route::get('butir-templates/{id}', [ButirTemplateController::class, 'show']);
    Route::post('butir-templates/{id}', [ButirTemplateController::class, 'store']);
    Route::delete('butir-templates/{id}', [ButirTemplateController::class, 'destroy']);
    Route::post('butir-templates/{id}/copy', [ButirTemplateController::class, 'copy']);

    // Pengisian Butir Routes
    Route::post('pengisian-butir/{id}/submit', [PengisianButirController::class, 'submit']);
    Route::post('pengisian-butir/{id}/approve', [PengisianButirController::class, 'approve']);
    Route::post('pengisian-butir/{id}/revision', [PengisianButirController::class, 'revision']);
    Route::get('pengisian-butir/{id}/check-lock-status', [PengisianButirController::class, 'checkLockStatus']);
    Route::post('pengisian-butir/{id}/acquire-lock', [PengisianButirController::class, 'acquireLock']);
    Route::post('pengisian-butir/{id}/release-lock', [PengisianButirController::class, 'releaseLock']);
    Route::post('pengisian-butir/{id}/extend-lock', [PengisianButirController::class, 'extendLock']);
    Route::get('pengisian-butir/{id}/check-edit-lock', [PengisianButirController::class, 'checkEditLock']);
    Route::get('pengisian-butir/periode/{periodeId}/summary', [PengisianButirController::class, 'summary']);
    Route::apiResource('pengisian-butir', PengisianButirController::class);

    // Butir Data Routes (c1-c30 Column Mapping)
    Route::prefix('pengisian-butirs/{pengisianButirId}')->group(function () {
        Route::get('/data', [ButirDataController::class, 'index']);
        Route::post('/data', [ButirDataController::class, 'store']);
        Route::post('/data/bulk', [ButirDataController::class, 'bulkStore']);
        Route::put('/data/sync', [ButirDataController::class, 'sync']);
        Route::get('/data/export', [ButirDataController::class, 'export']);
    });

    Route::prefix('butir-data')->group(function () {
        Route::put('/{id}', [ButirDataController::class, 'update']);
        Route::delete('/{id}', [ButirDataController::class, 'destroy']);
        Route::post('/query', [ButirDataController::class, 'query']);
    });

    // Data Sync Routes - SIAKAD Integration
    Route::post('pengisian-butir/{id}/sync-data', [DataSyncController::class, 'syncData']);
    Route::get('pengisian-butir/{id}/sync-logs', [DataSyncController::class, 'getSyncLogs']);
    Route::get('pengisian-butir/{id}/preview-sync', [DataSyncController::class, 'previewSync']);

    // Data Source Mapping Routes - Master Data for Table/Column Mapping
    Route::get('data-source-mappings/options', [DataSourceMappingController::class, 'options']);
    Route::post('data-source-mappings/test-connection', [DataSourceMappingController::class, 'testConnectionDirect']);
    Route::post('data-source-mappings/sample-data', [DataSourceMappingController::class, 'getSampleData']);
    Route::post('data-source-mappings/mapped-sample-data', [DataSourceMappingController::class, 'getMappedSampleData']);
    Route::post('data-source-mappings/{id}/toggle-active', [DataSourceMappingController::class, 'toggleActive']);
    Route::post('data-source-mappings/{id}/test-connection', [DataSourceMappingController::class, 'testConnection']);
    Route::apiResource('data-source-mappings', DataSourceMappingController::class);

    // Data Source Routes - Available External Data Sources
    Route::get('data-sources', [DataSourceController::class, 'index']);
    Route::get('data-sources/{type}/fields', [DataSourceController::class, 'getFields']);

    // Butir Column Mapping Routes
    Route::prefix('butir-akreditasis/{butirId}')->group(function () {
        Route::get('/mappings', [ButirMappingController::class, 'index']);
        Route::post('/mappings/setup', [ButirMappingController::class, 'setupFromFormConfig']);
        Route::put('/mappings', [ButirMappingController::class, 'update']);
        Route::get('/mappings/sample', [ButirMappingController::class, 'getSampleData']);
    });

    // Butir Comments Routes (Collaboration Feature)
    Route::get('pengisian-butir/{pengisianButirId}/comments', [ButirCommentController::class, 'index']);
    Route::post('pengisian-butir/{pengisianButirId}/comments', [ButirCommentController::class, 'store']);
    Route::put('butir-comments/{id}', [ButirCommentController::class, 'update']);
    Route::delete('butir-comments/{id}', [ButirCommentController::class, 'destroy']);
    Route::post('butir-comments/{id}/resolve', [ButirCommentController::class, 'resolve']);
    Route::post('butir-comments/{id}/unresolve', [ButirCommentController::class, 'unresolve']);

    // Dokumen Akreditasi Routes
    Route::get('dokumen-akreditasi/{id}/download', [DokumenAkreditasiController::class, 'download']);
    Route::post('dokumen-akreditasi/{id}/attach-butir', [DokumenAkreditasiController::class, 'attachToButir']);
    Route::apiResource('dokumen-akreditasi', DokumenAkreditasiController::class);

    // Notification Routes
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
    Route::post('notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);

    // Document Management Routes

    // Document Category Routes
    Route::get('document-categories/tree', [DocumentCategoryController::class, 'tree']);
    Route::apiResource('document-categories', DocumentCategoryController::class);

    // Document Routes
    Route::get('documents/my-documents', [DocumentController::class, 'myDocuments']);
    Route::get('documents/shared-with-me', [DocumentController::class, 'sharedWithMe']);
    Route::get('documents/{id}/download', [DocumentController::class, 'download']);
    Route::get('documents/{id}/view', [DocumentController::class, 'view']);
    Route::post('documents/{id}/upload-version', [DocumentController::class, 'uploadVersion']);
    Route::post('documents/{documentId}/restore-version/{versionNumber}', [DocumentController::class, 'restoreVersion']);
    Route::post('documents/{id}/update-status', [DocumentController::class, 'updateStatus']);
    Route::post('documents/{id}/share', [DocumentController::class, 'share']);
    Route::delete('document-shares/{shareId}', [DocumentController::class, 'revokeShare']);
    Route::delete('documents/{id}/force', [DocumentController::class, 'forceDestroy']);
    Route::apiResource('documents', DocumentController::class);

    // Audit Module Routes

    // Audit Plan Routes
    Route::get('audit-plans/active', [AuditPlanController::class, 'active']);
    Route::get('audit-plans/statistics', [AuditPlanController::class, 'statistics']);
    Route::post('audit-plans/{id}/approve', [AuditPlanController::class, 'approve']);
    Route::post('audit-plans/{id}/start', [AuditPlanController::class, 'start']);
    Route::post('audit-plans/{id}/complete', [AuditPlanController::class, 'complete']);
    Route::apiResource('audit-plans', AuditPlanController::class);

    // Audit Schedule Routes
    Route::get('audit-schedules/upcoming', [AuditScheduleController::class, 'upcoming']);
    Route::get('audit-schedules/calendar', [AuditScheduleController::class, 'calendar']);
    Route::get('audit-schedules/statistics', [AuditScheduleController::class, 'statistics']);
    Route::post('audit-schedules/{id}/start', [AuditScheduleController::class, 'start']);
    Route::post('audit-schedules/{id}/complete', [AuditScheduleController::class, 'complete']);
    Route::post('audit-schedules/{id}/reschedule', [AuditScheduleController::class, 'reschedule']);
    Route::apiResource('audit-schedules', AuditScheduleController::class);

    // Audit Finding Routes
    Route::get('audit-findings/overdue', [AuditFindingController::class, 'overdue']);
    Route::get('audit-findings/needing-attention', [AuditFindingController::class, 'needingAttention']);
    Route::get('audit-findings/statistics', [AuditFindingController::class, 'statistics']);
    Route::get('audit-findings/statistics-by-category', [AuditFindingController::class, 'statisticsByCategory']);
    Route::post('audit-findings/{id}/resolve', [AuditFindingController::class, 'resolve']);
    Route::post('audit-findings/{id}/verify', [AuditFindingController::class, 'verify']);
    Route::post('audit-findings/{id}/close', [AuditFindingController::class, 'close']);
    Route::post('audit-findings/{id}/reopen', [AuditFindingController::class, 'reopen']);
    Route::apiResource('audit-findings', AuditFindingController::class);

    // Audit External Routes
    Route::get('au-auditext/filter-columns', [App\Http\Controllers\Api\AuAuditextController::class, 'getFilterColumns']);
    Route::get('au-auditext/{id}/download', [App\Http\Controllers\Api\AuAuditextController::class, 'download']);
    Route::apiResource('au-auditext', App\Http\Controllers\Api\AuAuditextController::class);

    // RTL Routes
    Route::get('rtls/overdue', [RTLController::class, 'overdue']);
    Route::get('rtls/due-soon', [RTLController::class, 'dueSoon']);
    Route::get('rtls/pending-verification', [RTLController::class, 'pendingVerification']);
    Route::get('rtls/statistics', [RTLController::class, 'statistics']);
    Route::get('rtls/dashboard-statistics', [RTLController::class, 'dashboardStatistics']);
    Route::get('rtls/statistics-by-unit-kerja', [RTLController::class, 'statisticsByUnitKerja']);
    Route::post('rtls/{id}/start', [RTLController::class, 'start']);
    Route::post('rtls/{id}/complete', [RTLController::class, 'complete']);
    Route::post('rtls/{id}/progress', [RTLController::class, 'addProgress']);
    Route::post('rtls/{id}/verify', [RTLController::class, 'verify']);
    Route::apiResource('rtls', RTLController::class);

    // SPMI Module Routes

    // SPMI Standard Routes
    Route::get('spmi-standards/statistics', [SpmiStandardController::class, 'statistics']);
    Route::get('spmi-standards/due-for-review', [SpmiStandardController::class, 'getDueForReview']);
    Route::post('spmi-standards/{id}/approve', [SpmiStandardController::class, 'approve']);
    Route::post('spmi-standards/{id}/revise', [SpmiStandardController::class, 'revise']);
    Route::post('spmi-standards/{id}/archive', [SpmiStandardController::class, 'archive']);
    Route::apiResource('spmi-standards', SpmiStandardController::class);

    // SPMI Indicator Routes
    Route::get('spmi-indicators/statistics', [SpmiIndicatorController::class, 'statistics']);
    Route::post('spmi-indicators/{id}/activate', [SpmiIndicatorController::class, 'activate']);
    Route::post('spmi-indicators/{id}/deactivate', [SpmiIndicatorController::class, 'deactivate']);
    Route::post('spmi-indicators/{id}/targets', [SpmiIndicatorController::class, 'createTarget']);
    Route::put('spmi-indicators/{id}/targets/{targetId}', [SpmiIndicatorController::class, 'updateTarget']);
    Route::post('spmi-indicators/{id}/achievements', [SpmiIndicatorController::class, 'recordAchievement']);
    Route::apiResource('spmi-indicators', SpmiIndicatorController::class);

    // SPMI Monitoring Routes
    Route::get('spmi-monitorings/statistics', [SpmiMonitoringController::class, 'statistics']);
    Route::get('spmi-monitorings/dashboard-data', [SpmiMonitoringController::class, 'dashboardData']);
    Route::post('spmi-monitorings/{id}/start', [SpmiMonitoringController::class, 'start']);
    Route::post('spmi-monitorings/{id}/complete', [SpmiMonitoringController::class, 'complete']);
    Route::post('spmi-monitorings/{id}/upload-report', [SpmiMonitoringController::class, 'uploadReport']);
    Route::apiResource('spmi-monitorings', SpmiMonitoringController::class);

    // RTM Routes
    Route::get('rtms/statistics', [RTMController::class, 'statistics']);
    Route::get('rtms/upcoming', [RTMController::class, 'upcoming']);
    Route::post('rtms/{id}/start', [RTMController::class, 'start']);
    Route::post('rtms/{id}/complete', [RTMController::class, 'complete']);
    Route::post('rtms/{id}/cancel', [RTMController::class, 'cancel']);
    Route::post('rtms/{id}/participants', [RTMController::class, 'addParticipant']);
    Route::delete('rtms/{id}/participants', [RTMController::class, 'removeParticipant']);
    Route::post('rtms/{id}/attendance', [RTMController::class, 'markAttendance']);
    Route::post('rtms/{id}/upload-minutes', [RTMController::class, 'uploadMinutes']);
    Route::post('rtms/{id}/upload-attendance', [RTMController::class, 'uploadAttendance']);
    Route::apiResource('rtms', RTMController::class);

    // RTM Action Item Routes
    Route::get('rtm-action-items/statistics', [RTMActionItemController::class, 'statistics']);
    Route::get('rtm-action-items/dashboard-statistics', [RTMActionItemController::class, 'dashboardStatistics']);
    Route::get('rtm-action-items/overdue', [RTMActionItemController::class, 'overdue']);
    Route::get('rtm-action-items/due-soon', [RTMActionItemController::class, 'dueSoon']);
    Route::post('rtm-action-items/{id}/start', [RTMActionItemController::class, 'start']);
    Route::post('rtm-action-items/{id}/complete', [RTMActionItemController::class, 'complete']);
    Route::post('rtm-action-items/{id}/cancel', [RTMActionItemController::class, 'cancel']);
    Route::post('rtm-action-items/{id}/progress', [RTMActionItemController::class, 'addProgress']);
    Route::post('rtm-action-items/{id}/extend', [RTMActionItemController::class, 'extend']);
    Route::apiResource('rtm-action-items', RTMActionItemController::class);

    // Survey (Kuesioner) Module Routes
    // Survey Routes
    Route::get('surveys/statistics', [SurveyController::class, 'statistics']);
    Route::get('surveys/published', [SurveyController::class, 'published']);
    Route::get('surveys/active', [SurveyController::class, 'active']);
    Route::get('surveys/by-creator', [SurveyController::class, 'byCreator']);
    Route::post('surveys/{id}/publish', [SurveyController::class, 'publish']);
    Route::post('surveys/{id}/close', [SurveyController::class, 'close']);
    Route::post('surveys/{id}/duplicate', [SurveyController::class, 'duplicate']);
    Route::apiResource('surveys', SurveyController::class);

    // Survey Question Routes
    Route::get('surveys/{surveyId}/questions', [SurveyQuestionController::class, 'index']);
    Route::post('surveys/{surveyId}/questions', [SurveyQuestionController::class, 'store']);
    Route::post('surveys/{surveyId}/questions/reorder', [SurveyQuestionController::class, 'reorder']);
    Route::post('survey-questions/{id}/duplicate', [SurveyQuestionController::class, 'duplicate']);
    Route::apiResource('survey-questions', SurveyQuestionController::class)->except(['index', 'store']);

    // Survey Response Routes
    Route::get('surveys/{surveyId}/responses', [SurveyResponseController::class, 'index']);
    Route::post('surveys/{surveyId}/responses', [SurveyResponseController::class, 'store']);
    Route::get('surveys/{surveyId}/analytics', [SurveyResponseController::class, 'analytics']);
    Route::get('survey-responses/by-user', [SurveyResponseController::class, 'byUser']);
    Route::get('survey-responses/my-responses', [SurveyResponseController::class, 'myResponses']);
    Route::post('survey-responses/{id}/submit', [SurveyResponseController::class, 'submit']);
    Route::apiResource('survey-responses', SurveyResponseController::class)->except(['index', 'store']);

    // Usulan Dokumen Routes
    Route::get('usulan-dokumen/jenis-dokumen', [UsulanDokumenController::class, 'jenisDokumen']);
    Route::get('usulan-dokumen/statistics', [UsulanDokumenController::class, 'statistics']);
    Route::get('usulan-dokumen/manajemen-representatif', [UsulanDokumenController::class, 'manajemenRepresentatif']);
    Route::get('usulan-dokumen/current-user-info', [UsulanDokumenController::class, 'currentUserInfo']);
    Route::get('usulan-dokumen/unit-kerja', [UsulanDokumenController::class, 'unitKerja']);
    Route::post('usulan-dokumen/{id}/approve', [UsulanDokumenController::class, 'approve']);
    Route::post('usulan-dokumen/{id}/reject', [UsulanDokumenController::class, 'reject']);
    Route::apiResource('usulan-dokumen', UsulanDokumenController::class);

    // Manajemen Representatif Routes
    Route::get('manajemen-representatif/active', [ManajemenRepresentatifController::class, 'active']);
    Route::post('manajemen-representatif/{id}/toggle-active', [ManajemenRepresentatifController::class, 'toggleActive']);
    Route::get('manajemen-representatif/{id}/download-sk', [ManajemenRepresentatifController::class, 'downloadSk']);
    Route::delete('manajemen-representatif/{id}/delete-sk', [ManajemenRepresentatifController::class, 'deleteSk']);
    Route::apiResource('manajemen-representatif', ManajemenRepresentatifController::class);

    // Jenis Dokumen Routes
    Route::post('jenis-dokumen/{id}/toggle-active', [JenisDokumenController::class, 'toggleActive']);
    Route::apiResource('jenis-dokumen', JenisDokumenController::class);

    // Badan Sertifikasi (Audit Internal) Routes
    Route::get('badan-sertifikasi/active', [BadanSertifikasiController::class, 'active']);
    Route::apiResource('badan-sertifikasi', BadanSertifikasiController::class);

    // Badan Sertifikasi ISO Routes
    Route::get('badan-sertifikasi-iso/active', [BadanSertifikasiIsoController::class, 'active']);
    Route::apiResource('badan-sertifikasi-iso', BadanSertifikasiIsoController::class);
});

// Periode Audit Internal Routes
Route::get('periode-audit/active', [App\Http\Controllers\Api\PeriodeAuditController::class, 'active']);
Route::post('periode-audit/{id}/toggle-status', [App\Http\Controllers\Api\PeriodeAuditController::class, 'toggleStatus']);
Route::apiResource('periode-audit', App\Http\Controllers\Api\PeriodeAuditController::class);

// Periode Audit ISO Routes
Route::get('periode-audit-iso/active', [App\Http\Controllers\Api\PeriodeAuditIsoController::class, 'active']);
Route::post('periode-audit-iso/{id}/toggle-status', [App\Http\Controllers\Api\PeriodeAuditIsoController::class, 'toggleStatus']);
Route::apiResource('periode-audit-iso', App\Http\Controllers\Api\PeriodeAuditIsoController::class);

// SK Auditor Internal Routes
Route::get('sk-auditor-internal/active', [App\Http\Controllers\Api\SkAuditorInternalController::class, 'active']);
Route::post('sk-auditor-internal/{id}/toggle-status', [App\Http\Controllers\Api\SkAuditorInternalController::class, 'toggleStatus']);
Route::apiResource('sk-auditor-internal', App\Http\Controllers\Api\SkAuditorInternalController::class);

// SK Auditor ISO Routes
Route::get('sk-auditor-iso/active', [App\Http\Controllers\Api\SkAuditorIsoController::class, 'active']);
Route::post('sk-auditor-iso/{id}/toggle-status', [App\Http\Controllers\Api\SkAuditorIsoController::class, 'toggleStatus']);
Route::apiResource('sk-auditor-iso', App\Http\Controllers\Api\SkAuditorIsoController::class);

// Checklist Audit Mutu Routes
Route::get('au-checklist/active', [App\Http\Controllers\Api\AuChecklistController::class, 'active']);
Route::post('au-checklist/{id}/toggle-active', [App\Http\Controllers\Api\AuChecklistController::class, 'toggleActive']);
Route::apiResource('au-checklist', App\Http\Controllers\Api\AuChecklistController::class);

// Checklist Audit ISO Routes
Route::get('au-checklist-iso/active', [App\Http\Controllers\Api\AuChecklistIsoController::class, 'active']);
Route::post('au-checklist-iso/{id}/toggle-active', [App\Http\Controllers\Api\AuChecklistIsoController::class, 'toggleActive']);
Route::apiResource('au-checklist-iso', App\Http\Controllers\Api\AuChecklistIsoController::class);

// Settings Routes (Admin only)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/settings', [SettingController::class, 'index']);
    Route::get('/settings/group/{group}', [SettingController::class, 'getByGroup']);
    Route::get('/settings/{key}', [SettingController::class, 'show']);
    Route::post('/settings', [SettingController::class, 'store']);
    Route::post('/settings/upload-image', [SettingController::class, 'uploadImage']);
    Route::put('/settings', [SettingController::class, 'update']);
    Route::delete('/settings/{key}', [SettingController::class, 'destroy']);
});

// Pegawai Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('pegawai', [App\Http\Controllers\Api\PegawaiController::class, 'index']);
});

// Penugasan Audit Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('au-penugasan', App\Http\Controllers\Api\AuPenugasanController::class);
    Route::apiResource('au-penugasan-iso', App\Http\Controllers\Api\AuPenugasanIsoController::class);
});

// Laporan Audit Internal Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('au-laporan-audit', App\Http\Controllers\Api\AuLaporanAuditController::class);

    // Tab 1: Daftar Hadir Audit
    Route::get('au-laporan-audit/{kodelap}/pelaksanaan', [App\Http\Controllers\Api\AuPelaksanaanController::class, 'index']);
    Route::post('au-laporan-audit/{kodelap}/pelaksanaan', [App\Http\Controllers\Api\AuPelaksanaanController::class, 'store']);
    Route::get('au-pelaksanaan/{kodepelaksanaan}', [App\Http\Controllers\Api\AuPelaksanaanController::class, 'show']);
    Route::put('au-pelaksanaan/{kodepelaksanaan}', [App\Http\Controllers\Api\AuPelaksanaanController::class, 'update']);
    Route::delete('au-pelaksanaan/{kodepelaksanaan}', [App\Http\Controllers\Api\AuPelaksanaanController::class, 'destroy']);

    // Tab 2: Perencanaan Audit
    Route::get('au-laporan-audit/{kodelap}/jadwal-audit', [App\Http\Controllers\Api\AuJadwalAuditController::class, 'index']);
    Route::post('au-laporan-audit/{kodelap}/jadwal-audit', [App\Http\Controllers\Api\AuJadwalAuditController::class, 'store']);
    Route::get('au-jadwal-audit/{kodejadwalaudit}', [App\Http\Controllers\Api\AuJadwalAuditController::class, 'show']);
    Route::put('au-jadwal-audit/{kodejadwalaudit}', [App\Http\Controllers\Api\AuJadwalAuditController::class, 'update']);
    Route::delete('au-jadwal-audit/{kodejadwalaudit}', [App\Http\Controllers\Api\AuJadwalAuditController::class, 'destroy']);

    // Tab 3: Checklist Audit
    Route::get('au-laporan-audit/{kodelap}/checklist', [App\Http\Controllers\Api\AuChecklistController::class, 'index']);
    Route::post('au-laporan-audit/{kodelap}/checklist', [App\Http\Controllers\Api\AuChecklistController::class, 'store']);
    Route::get('au-checklist/{nochecklist}', [App\Http\Controllers\Api\AuChecklistController::class, 'show']);
    Route::put('au-checklist/{nochecklist}', [App\Http\Controllers\Api\AuChecklistController::class, 'update']);
    Route::delete('au-checklist/{nochecklist}', [App\Http\Controllers\Api\AuChecklistController::class, 'destroy']);

    // Tab 4: Temuan Positif
    Route::get('au-laporan-audit/{kodelap}/saran-audit', [App\Http\Controllers\Api\AuSaranAuditController::class, 'index']);
    Route::post('au-laporan-audit/{kodelap}/saran-audit', [App\Http\Controllers\Api\AuSaranAuditController::class, 'store']);
    Route::get('au-saran-audit/{kodesaranaudit}', [App\Http\Controllers\Api\AuSaranAuditController::class, 'show']);
    Route::put('au-saran-audit/{kodesaranaudit}', [App\Http\Controllers\Api\AuSaranAuditController::class, 'update']);
    Route::delete('au-saran-audit/{kodesaranaudit}', [App\Http\Controllers\Api\AuSaranAuditController::class, 'destroy']);

    // Tab 5: Temuan Audit
    Route::get('au-laporan-audit/{kodelap}/temuan-audit', [App\Http\Controllers\Api\AuTemuanAuditController::class, 'index']);
    Route::post('au-laporan-audit/{kodelap}/temuan-audit', [App\Http\Controllers\Api\AuTemuanAuditController::class, 'store']);
    Route::get('au-temuan-audit/{notemuan}', [App\Http\Controllers\Api\AuTemuanAuditController::class, 'show']);
    Route::put('au-temuan-audit/{notemuan}', [App\Http\Controllers\Api\AuTemuanAuditController::class, 'update']);
    Route::delete('au-temuan-audit/{notemuan}', [App\Http\Controllers\Api\AuTemuanAuditController::class, 'destroy']);

    // Master Unit
    Route::get('ms-unit', [App\Http\Controllers\Api\MsUnitController::class, 'index']);
    Route::get('ms-unit/prodi-list', [App\Http\Controllers\Api\MsUnitController::class, 'getProdiList']);

    // Referensi Kuesioner - Jenis Soal Routes
    Route::get('qu-jenis-soal/all', [App\Http\Controllers\Api\QuJenisSoalAkadController::class, 'all']);
    Route::apiResource('qu-jenis-soal', App\Http\Controllers\Api\QuJenisSoalAkadController::class);

    // Referensi Kuesioner - Tipe Jawaban Routes
    Route::get('ms-answer-type/all', [App\Http\Controllers\Api\MsAnswerTypeController::class, 'all']);
    Route::get('ms-answer-type/answer-choices', [App\Http\Controllers\Api\MsAnswerTypeController::class, 'getAnswerChoices']);
    Route::apiResource('ms-answer-type', App\Http\Controllers\Api\MsAnswerTypeController::class);

    // Referensi Kuesioner - Daftar Pertanyaan Routes
    Route::get('qu-question/tree', [App\Http\Controllers\Api\QuQuestionController::class, 'tree']);
    Route::get('qu-question/answer-types', [App\Http\Controllers\Api\QuQuestionController::class, 'getAnswerTypes']);
    Route::get('qu-question/parent-options', [App\Http\Controllers\Api\QuQuestionController::class, 'getParentOptions']);
    Route::post('qu-question/{id}/move-up', [App\Http\Controllers\Api\QuQuestionController::class, 'moveUp']);
    Route::post('qu-question/{id}/move-down', [App\Http\Controllers\Api\QuQuestionController::class, 'moveDown']);
    Route::apiResource('qu-question', App\Http\Controllers\Api\QuQuestionController::class);

    // Referensi Kuesioner - Daftar Responden Routes
    Route::get('lv-user-group/all', [App\Http\Controllers\Api\LvUserGroupController::class, 'all']);
    Route::apiResource('lv-user-group', App\Http\Controllers\Api\LvUserGroupController::class);

    // Referensi Kuesioner - Index Kuesioner Routes
    Route::get('ms-index-kuesioner/all', [App\Http\Controllers\Api\MsIndexKuesionerController::class, 'all']);
    Route::apiResource('ms-index-kuesioner', App\Http\Controllers\Api\MsIndexKuesionerController::class);

    // Referensi Kuesioner - Daftar Kuesioner Non Akademik Routes (Full CRUD)
    Route::apiResource('qu-quisioner', App\Http\Controllers\Api\QuQuisionerController::class);

    // Referensi Kuesioner - Periode Kuesioner Non Akademik Routes (Full CRUD)
    Route::apiResource('qu-periodequisioner', App\Http\Controllers\Api\QuPeriodequisionerController::class);

    // Referensi Kuesioner - Hasil Kuesioner Non Akademik Routes (Read-only)
    Route::get('qu-hasil-kuesioner', [App\Http\Controllers\Api\QuHasilKuesionerController::class, 'index']);
    Route::get('qu-hasil-kuesioner/detail', [App\Http\Controllers\Api\QuHasilKuesionerController::class, 'getDetail']);
    Route::get('qu-hasil-kuesioner/saran', [App\Http\Controllers\Api\QuHasilKuesionerController::class, 'getSaran']);
    Route::get('qu-hasil-kuesioner/filter-options', [App\Http\Controllers\Api\QuHasilKuesionerController::class, 'getFilterOptions']);
    Route::get('qu-hasil-kuesioner/debug', [App\Http\Controllers\Api\QuHasilKuesionerController::class, 'debug']);

    // Referensi Kuesioner - Statistika Kuesioner Non Akademik Routes (Read-only)
    Route::get('qu-statistik-kuesioner/filter-options', [App\Http\Controllers\Api\QuStatistikKuesionerController::class, 'getFilterOptions']);
    Route::get('qu-statistik-kuesioner/statistik', [App\Http\Controllers\Api\QuStatistikKuesionerController::class, 'getStatistik']);

    // Referensi Kuesioner - Daftar Rekanan Routes (Read & Delete only)
    Route::get('ms-rekanan/jenis-options', [App\Http\Controllers\Api\MsRekananController::class, 'getJenisOptions']);
    Route::get('ms-rekanan', [App\Http\Controllers\Api\MsRekananController::class, 'index']);
    Route::get('ms-rekanan/{id}', [App\Http\Controllers\Api\MsRekananController::class, 'show']);
    Route::delete('ms-rekanan/{id}', [App\Http\Controllers\Api\MsRekananController::class, 'destroy']);

    // Referensi Pelengkap - Pengumuman & Berita Routes (Full CRUD)
    Route::get('ms-pengumuman/jenis-options', [App\Http\Controllers\Api\MsPengumumanController::class, 'getJenisOptions']);
    Route::get('ms-pengumuman', [App\Http\Controllers\Api\MsPengumumanController::class, 'index']);
    Route::post('ms-pengumuman', [App\Http\Controllers\Api\MsPengumumanController::class, 'store']);
    Route::get('ms-pengumuman/{id}', [App\Http\Controllers\Api\MsPengumumanController::class, 'show']);
    Route::put('ms-pengumuman/{id}', [App\Http\Controllers\Api\MsPengumumanController::class, 'update']);
    Route::delete('ms-pengumuman/{id}', [App\Http\Controllers\Api\MsPengumumanController::class, 'destroy']);

    // Referensi Pelengkap - Program Pendidikan Routes (Full CRUD)
    Route::get('lv-progpend/all', [App\Http\Controllers\Api\LvProgpendController::class, 'all']);
    Route::get('lv-progpend', [App\Http\Controllers\Api\LvProgpendController::class, 'index']);
    Route::post('lv-progpend', [App\Http\Controllers\Api\LvProgpendController::class, 'store']);
    Route::get('lv-progpend/{program}', [App\Http\Controllers\Api\LvProgpendController::class, 'show']);
    Route::put('lv-progpend/{program}', [App\Http\Controllers\Api\LvProgpendController::class, 'update']);
    Route::delete('lv-progpend/{program}', [App\Http\Controllers\Api\LvProgpendController::class, 'destroy']);

    // Referensi Program Kerja - Rencana Strategis Routes (Full CRUD)
    Route::get('rk-program-renstra/all', [App\Http\Controllers\Api\RkProgramRenstraController::class, 'all']);
    Route::get('rk-program-renstra', [App\Http\Controllers\Api\RkProgramRenstraController::class, 'index']);
    Route::post('rk-program-renstra', [App\Http\Controllers\Api\RkProgramRenstraController::class, 'store']);
    Route::get('rk-program-renstra/{id}', [App\Http\Controllers\Api\RkProgramRenstraController::class, 'show']);
    Route::put('rk-program-renstra/{id}', [App\Http\Controllers\Api\RkProgramRenstraController::class, 'update']);
    Route::delete('rk-program-renstra/{id}', [App\Http\Controllers\Api\RkProgramRenstraController::class, 'destroy']);

    // Referensi Program Kerja - Sasaran Kerja Routes (Full CRUD)
    Route::get('rk-sasaran/all', [App\Http\Controllers\Api\RkSasaranController::class, 'all']);
    Route::get('rk-sasaran', [App\Http\Controllers\Api\RkSasaranController::class, 'index']);
    Route::post('rk-sasaran', [App\Http\Controllers\Api\RkSasaranController::class, 'store']);
    Route::get('rk-sasaran/{kodesasaran}', [App\Http\Controllers\Api\RkSasaranController::class, 'show']);
    Route::put('rk-sasaran/{kodesasaran}', [App\Http\Controllers\Api\RkSasaranController::class, 'update']);
    Route::delete('rk-sasaran/{kodesasaran}', [App\Http\Controllers\Api\RkSasaranController::class, 'destroy']);

    // Referensi Program Kerja - Program Routes (Full CRUD)
    Route::get('rk-program/all', [App\Http\Controllers\Api\RkProgramController::class, 'all']);
    Route::get('rk-program', [App\Http\Controllers\Api\RkProgramController::class, 'index']);
    Route::post('rk-program', [App\Http\Controllers\Api\RkProgramController::class, 'store']);
    Route::get('rk-program/{kodeprogram}', [App\Http\Controllers\Api\RkProgramController::class, 'show']);
    Route::put('rk-program/{kodeprogram}', [App\Http\Controllers\Api\RkProgramController::class, 'update']);
    Route::delete('rk-program/{kodeprogram}', [App\Http\Controllers\Api\RkProgramController::class, 'destroy']);

    // Referensi Program Kerja - Indikator Kinerja Routes (Full CRUD + Import/Export)
    Route::get('rk-indikator/all', [App\Http\Controllers\Api\RkIndikatorController::class, 'all']);
    Route::get('rk-indikator/download-template', [App\Http\Controllers\Api\RkIndikatorController::class, 'downloadTemplate']);
    Route::post('rk-indikator/import', [App\Http\Controllers\Api\RkIndikatorController::class, 'import']);
    Route::get('rk-indikator', [App\Http\Controllers\Api\RkIndikatorController::class, 'index']);
    Route::post('rk-indikator', [App\Http\Controllers\Api\RkIndikatorController::class, 'store']);
    Route::get('rk-indikator/{id}', [App\Http\Controllers\Api\RkIndikatorController::class, 'show']);
    Route::put('rk-indikator/{id}', [App\Http\Controllers\Api\RkIndikatorController::class, 'update']);
    Route::delete('rk-indikator/{id}', [App\Http\Controllers\Api\RkIndikatorController::class, 'destroy']);

    // Referensi Standar Mutu - Standar Routes (Full CRUD)
    Route::get('sm-standar/all', [App\Http\Controllers\Api\SmStandarController::class, 'all']);
    Route::get('sm-standar', [App\Http\Controllers\Api\SmStandarController::class, 'index']);
    Route::post('sm-standar', [App\Http\Controllers\Api\SmStandarController::class, 'store']);
    Route::get('sm-standar/{id}', [App\Http\Controllers\Api\SmStandarController::class, 'show']);
    Route::put('sm-standar/{id}', [App\Http\Controllers\Api\SmStandarController::class, 'update']);
    Route::delete('sm-standar/{id}', [App\Http\Controllers\Api\SmStandarController::class, 'destroy']);

    // Referensi Standar Mutu - Standar Periode Routes (Full CRUD)
    Route::get('sm-periode/all', [App\Http\Controllers\Api\SmPeriodeController::class, 'all']);
    Route::get('sm-periode', [App\Http\Controllers\Api\SmPeriodeController::class, 'index']);
    Route::post('sm-periode', [App\Http\Controllers\Api\SmPeriodeController::class, 'store']);
    Route::get('sm-periode/{id}', [App\Http\Controllers\Api\SmPeriodeController::class, 'show']);
    Route::put('sm-periode/{id}', [App\Http\Controllers\Api\SmPeriodeController::class, 'update']);
    Route::delete('sm-periode/{id}', [App\Http\Controllers\Api\SmPeriodeController::class, 'destroy']);

    // Referensi Akreditasi - Level Akses Routes (Full CRUD)
    Route::get('bp-levelakses/all', [App\Http\Controllers\Api\BpLevelaksesController::class, 'all']);
    Route::get('bp-levelakses', [App\Http\Controllers\Api\BpLevelaksesController::class, 'index']);
    Route::post('bp-levelakses', [App\Http\Controllers\Api\BpLevelaksesController::class, 'store']);
    Route::get('bp-levelakses/{kodelevel}', [App\Http\Controllers\Api\BpLevelaksesController::class, 'show']);
    Route::put('bp-levelakses/{kodelevel}', [App\Http\Controllers\Api\BpLevelaksesController::class, 'update']);
    Route::delete('bp-levelakses/{kodelevel}', [App\Http\Controllers\Api\BpLevelaksesController::class, 'destroy']);

    // Referensi Akreditasi - Jenis Buku Routes (Full CRUD)
    Route::get('bp-jenisbuku/all', [App\Http\Controllers\Api\BpJenisbukuController::class, 'all']);
    Route::get('bp-jenisbuku', [App\Http\Controllers\Api\BpJenisbukuController::class, 'index']);
    Route::post('bp-jenisbuku', [App\Http\Controllers\Api\BpJenisbukuController::class, 'store']);
    Route::get('bp-jenisbuku/{kodejenisbuku}', [App\Http\Controllers\Api\BpJenisbukuController::class, 'show']);
    Route::put('bp-jenisbuku/{kodejenisbuku}', [App\Http\Controllers\Api\BpJenisbukuController::class, 'update']);
    Route::delete('bp-jenisbuku/{kodejenisbuku}', [App\Http\Controllers\Api\BpJenisbukuController::class, 'destroy']);

    // Referensi Akreditasi - Edisi Akreditasi Routes (Full CRUD)
    Route::get('bp-banpt/level-akses', [App\Http\Controllers\Api\BpBanptController::class, 'getLevelAkses']);
    Route::get('bp-banpt/jenis-buku', [App\Http\Controllers\Api\BpBanptController::class, 'getJenisBuku']);
    Route::get('bp-banpt', [App\Http\Controllers\Api\BpBanptController::class, 'index']);
    Route::post('bp-banpt', [App\Http\Controllers\Api\BpBanptController::class, 'store']);
    Route::get('bp-banpt/{kodebanpt}', [App\Http\Controllers\Api\BpBanptController::class, 'show']);
    Route::put('bp-banpt/{kodebanpt}', [App\Http\Controllers\Api\BpBanptController::class, 'update']);
    Route::delete('bp-banpt/{kodebanpt}', [App\Http\Controllers\Api\BpBanptController::class, 'destroy']);

    // Referensi Akreditasi - Butir Akreditasi Routes (Full CRUD)
    Route::get('bp-butirbanpt/edisi-list', [App\Http\Controllers\Api\BpButirbanptController::class, 'getEdisiList']);
    Route::get('bp-butirbanpt', [App\Http\Controllers\Api\BpButirbanptController::class, 'index']);
    Route::post('bp-butirbanpt', [App\Http\Controllers\Api\BpButirbanptController::class, 'store']);
    Route::get('bp-butirbanpt/{nobutir}/{kodebanpt}', [App\Http\Controllers\Api\BpButirbanptController::class, 'show']);
    Route::put('bp-butirbanpt/{nobutir}/{kodebanpt}', [App\Http\Controllers\Api\BpButirbanptController::class, 'update']);
    Route::delete('bp-butirbanpt', [App\Http\Controllers\Api\BpButirbanptController::class, 'destroy']);

    // Referensi Akreditasi - Butir Tabel Routes (Kolom & Sub-Kolom)
    Route::get('bp-butirbanpt-tabel/{nobutir}/{kodebanpt}', [App\Http\Controllers\Api\BpButirbanptTabelController::class, 'index']);
    Route::post('bp-butirbanpt-tabel', [App\Http\Controllers\Api\BpButirbanptTabelController::class, 'store']);
    Route::put('bp-butirbanpt-tabel/{id}', [App\Http\Controllers\Api\BpButirbanptTabelController::class, 'update']);
    Route::delete('bp-butirbanpt-tabel/{id}', [App\Http\Controllers\Api\BpButirbanptTabelController::class, 'destroy']);
    Route::post('bp-butirbanpt-tabel-detail', [App\Http\Controllers\Api\BpButirbanptTabelController::class, 'storeDetail']);
    Route::put('bp-butirbanpt-tabel-detail/{id}', [App\Http\Controllers\Api\BpButirbanptTabelController::class, 'updateDetail']);
    Route::delete('bp-butirbanpt-tabel-detail/{id}', [App\Http\Controllers\Api\BpButirbanptTabelController::class, 'destroyDetail']);

    // Referensi Akreditasi - Dokumen Pendukung Routes (Full CRUD)
    Route::get('ms-dokumenpend/butir-list/{kodebanpt}', [App\Http\Controllers\Api\MsDokumenpendController::class, 'getButirList']);
    Route::get('ms-dokumenpend', [App\Http\Controllers\Api\MsDokumenpendController::class, 'index']);
    Route::post('ms-dokumenpend', [App\Http\Controllers\Api\MsDokumenpendController::class, 'store']);
    Route::put('ms-dokumenpend', [App\Http\Controllers\Api\MsDokumenpendController::class, 'update']);
    Route::delete('ms-dokumenpend', [App\Http\Controllers\Api\MsDokumenpendController::class, 'destroy']);

    // Referensi Akreditasi - Komponen Evaluasi Diri Routes (Full CRUD)
    Route::get('ms-evaluasidiri/edisi-list', [App\Http\Controllers\Api\MsEvaluasidiriController::class, 'getEdisiList']);
    Route::get('ms-evaluasidiri', [App\Http\Controllers\Api\MsEvaluasidiriController::class, 'index']);
    Route::post('ms-evaluasidiri', [App\Http\Controllers\Api\MsEvaluasidiriController::class, 'store']);
    Route::get('ms-evaluasidiri/{kodekomp}/{kodebanpt}', [App\Http\Controllers\Api\MsEvaluasidiriController::class, 'show']);
    Route::put('ms-evaluasidiri/{kodekomp}/{kodebanpt}', [App\Http\Controllers\Api\MsEvaluasidiriController::class, 'update']);
    Route::delete('ms-evaluasidiri', [App\Http\Controllers\Api\MsEvaluasidiriController::class, 'destroy']);

    // Referensi Akreditasi - Edisi Penilaian SPMI Routes (Full CRUD)
    Route::get('sm-spmi/banpt-list', [App\Http\Controllers\Api\SmSpmiController::class, 'getBanptList']);
    Route::get('sm-spmi', [App\Http\Controllers\Api\SmSpmiController::class, 'index']);
    Route::post('sm-spmi', [App\Http\Controllers\Api\SmSpmiController::class, 'store']);
    Route::get('sm-spmi/{kodespmi}', [App\Http\Controllers\Api\SmSpmiController::class, 'show']);
    Route::put('sm-spmi/{kodespmi}', [App\Http\Controllers\Api\SmSpmiController::class, 'update']);
    Route::delete('sm-spmi/{kodespmi}', [App\Http\Controllers\Api\SmSpmiController::class, 'destroy']);

    // Referensi Akreditasi - Elemen Penilaian Akreditasi Routes (Full CRUD)
    Route::get('sm-butirspmi/edisi-list', [App\Http\Controllers\Api\SmButirspmiController::class, 'getEdisiList']);
    Route::get('sm-butirspmi/next-no', [App\Http\Controllers\Api\SmButirspmiController::class, 'getNextNoButir']);
    Route::get('sm-butirspmi', [App\Http\Controllers\Api\SmButirspmiController::class, 'index']);
    Route::post('sm-butirspmi', [App\Http\Controllers\Api\SmButirspmiController::class, 'store']);
    Route::get('sm-butirspmi/{nobutirspmi}/{kodespmi}', [App\Http\Controllers\Api\SmButirspmiController::class, 'show']);
    Route::put('sm-butirspmi/{nobutirspmi}/{kodespmi}', [App\Http\Controllers\Api\SmButirspmiController::class, 'update']);
    Route::delete('sm-butirspmi', [App\Http\Controllers\Api\SmButirspmiController::class, 'destroy']);

    // Referensi Akreditasi - Setting Hak Akses Routes
    Route::get('bp-sethakakses/periode-list', [App\Http\Controllers\Api\BpSethakaksesController::class, 'getPeriodeList']);
    Route::get('bp-sethakakses/jenisbuku-list', [App\Http\Controllers\Api\BpSethakaksesController::class, 'getJenisBukuList']);
    Route::get('bp-sethakakses/role-list', [App\Http\Controllers\Api\BpSethakaksesController::class, 'getRoleList']);
    Route::get('bp-sethakakses', [App\Http\Controllers\Api\BpSethakaksesController::class, 'index']);
    Route::post('bp-sethakakses/save', [App\Http\Controllers\Api\BpSethakaksesController::class, 'save']);

    // Referensi Akreditasi - Jenis Validasi Routes (Full CRUD)
    Route::get('lv-validasi', [App\Http\Controllers\Api\LvValidasiController::class, 'index']);
    Route::post('lv-validasi', [App\Http\Controllers\Api\LvValidasiController::class, 'store']);
    Route::get('lv-validasi/{kodevalidasi}', [App\Http\Controllers\Api\LvValidasiController::class, 'show']);
    Route::put('lv-validasi/{kodevalidasi}', [App\Http\Controllers\Api\LvValidasiController::class, 'update']);
    Route::delete('lv-validasi/{kodevalidasi}', [App\Http\Controllers\Api\LvValidasiController::class, 'destroy']);

    // Referensi Akreditasi - Setting Validasi Routes
    Route::get('bp-setvalidasi/periode-list', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'getPeriodeList']);
    Route::get('bp-setvalidasi/jenisbuku-list', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'getJenisBukuList']);
    Route::get('bp-setvalidasi/role-borang', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'getRoleBorang']);
    Route::get('bp-setvalidasi/validasi-by-akses', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'getValidasiByAkses']);
    Route::get('bp-setvalidasi/urutan-data', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'getUrutanData']);
    Route::get('bp-setvalidasi', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'index']);
    Route::post('bp-setvalidasi', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'store']);
    Route::delete('bp-setvalidasi', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'destroy']);
    Route::post('bp-setvalidasi/save-urutan', [App\Http\Controllers\Api\BpSetvalidasiController::class, 'saveUrutan']);

    // Kuesioner Akademik - Periode Kuesioner Routes
    Route::get('qu-periodeakad', [App\Http\Controllers\Api\QuPeriodeakadController::class, 'index']);
    Route::post('qu-periodeakad', [App\Http\Controllers\Api\QuPeriodeakadController::class, 'store']);
    Route::get('qu-periodeakad/{idperiode}', [App\Http\Controllers\Api\QuPeriodeakadController::class, 'show']);
    Route::post('qu-periodeakad/tarik-data', [App\Http\Controllers\Api\QuPeriodeakadController::class, 'tarikData']);

    // Kuesioner Akademik - Soal Kuesioner Routes
    Route::get('qu-soalquesioner', [App\Http\Controllers\Api\QuSoalquesionerController::class, 'index']);
    Route::get('qu-soalquesioner/periode-list', [App\Http\Controllers\Api\QuSoalquesionerController::class, 'getPeriodeList']);
    Route::get('qu-soalquesioner/jenissoal-list', [App\Http\Controllers\Api\QuSoalquesionerController::class, 'getJenisSoalList']);
    Route::post('qu-soalquesioner/tarik-data', [App\Http\Controllers\Api\QuSoalquesionerController::class, 'tarikData']);
    Route::get('qu-soalquesioner/{idsoal}', [App\Http\Controllers\Api\QuSoalquesionerController::class, 'show']);

    // Kuesioner Akademik - Hasil Kuesioner IKMKD Routes
    Route::get('qu-rekaphasilquesioner', [App\Http\Controllers\Api\QuRekaphasilquesionerController::class, 'index']);
    Route::get('qu-rekaphasilquesioner/periode-list', [App\Http\Controllers\Api\QuRekaphasilquesionerController::class, 'getPeriodeList']);
    Route::get('qu-rekaphasilquesioner/unit-list', [App\Http\Controllers\Api\QuRekaphasilquesionerController::class, 'getUnitList']);
    Route::post('qu-rekaphasilquesioner/tarik-data', [App\Http\Controllers\Api\QuRekaphasilquesionerController::class, 'tarikData']);
    Route::get('qu-rekaphasilquesioner/detail', [App\Http\Controllers\Api\QuRekaphasilquesionerController::class, 'getDetail']);

    // Kuesioner Akademik - Rekap E-Learning Routes
    Route::get('qu-rekaphasilquesionerelearning', [App\Http\Controllers\Api\QuRekaphasilquesionerelearningController::class, 'index']);
    Route::get('qu-rekaphasilquesionerelearning/periode-list', [App\Http\Controllers\Api\QuRekaphasilquesionerelearningController::class, 'getPeriodeList']);
    Route::get('qu-rekaphasilquesionerelearning/unit-list', [App\Http\Controllers\Api\QuRekaphasilquesionerelearningController::class, 'getUnitList']);
    Route::post('qu-rekaphasilquesionerelearning/tarik-data', [App\Http\Controllers\Api\QuRekaphasilquesionerelearningController::class, 'tarikData']);

    // Module Access Routes (Role & Module Selection)
    Route::prefix('module-access')->group(function () {
        Route::get('menu', [App\Http\Controllers\Api\ModuleAccessController::class, 'getMenu']);
        Route::post('access', [App\Http\Controllers\Api\ModuleAccessController::class, 'accessModule']);
        Route::get('current-session', [App\Http\Controllers\Api\ModuleAccessController::class, 'getCurrentSession']);
        Route::post('switch', [App\Http\Controllers\Api\ModuleAccessController::class, 'switchContext']);
        Route::post('end-session', [App\Http\Controllers\Api\ModuleAccessController::class, 'endSession']);
    });

    // Module Management Routes (Admin only)
    Route::apiResource('modules', App\Http\Controllers\Api\ModuleController::class);
    Route::post('modules/{id}/toggle-active', [App\Http\Controllers\Api\ModuleController::class, 'toggleActive']);

    // User Module Role Assignment Routes (Admin only)
    Route::prefix('user-module-roles')->group(function () {
        Route::get('user/{userId}', [App\Http\Controllers\Api\UserModuleRoleController::class, 'getUserRoles']);
        Route::post('assign', [App\Http\Controllers\Api\UserModuleRoleController::class, 'assign']);
        Route::delete('{id}', [App\Http\Controllers\Api\UserModuleRoleController::class, 'revoke']);
        Route::post('bulk-assign', [App\Http\Controllers\Api\UserModuleRoleController::class, 'bulkAssign']);
    });

    // User Login History Routes (Admin only)
    Route::prefix('admin/user-login-history')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\UserLoginHistoryController::class, 'index']);
        Route::get('/roles', [App\Http\Controllers\Api\UserLoginHistoryController::class, 'getRoles']);
        Route::get('/statistics', [App\Http\Controllers\Api\UserLoginHistoryController::class, 'statistics']);
    });

    // Admin Unit Kerja Routes (Admin only)
    Route::prefix('admin/unit-kerja')->group(function () {
        Route::get('/', [AdminUnitKerjaController::class, 'index']);
        Route::get('/{kodeunit}', [AdminUnitKerjaController::class, 'show']);
        Route::put('/{kodeunit}', [AdminUnitKerjaController::class, 'update']);
    });

    // Admin Modul Routes (Admin only)
    Route::prefix('admin/modul')->group(function () {
        Route::get('/', [AdminModulController::class, 'index']);
        Route::post('/', [AdminModulController::class, 'store']);
        Route::put('/{kodemodul}', [AdminModulController::class, 'update']);
        Route::delete('/{kodemodul}', [AdminModulController::class, 'destroy']);
    });

    // Admin Menu Routes (Admin only)
    Route::prefix('admin/menu')->group(function () {
        Route::get('/modul-list', [AdminMenuController::class, 'getModulList']);
        Route::get('/navigation', [AdminMenuController::class, 'getNavigationMenu']);
        Route::get('/', [AdminMenuController::class, 'index']);
        Route::get('/{idmenu}', [AdminMenuController::class, 'show']);
        Route::post('/', [AdminMenuController::class, 'store']);
        Route::put('/{idmenu}', [AdminMenuController::class, 'update']);
        Route::delete('/{idmenu}', [AdminMenuController::class, 'destroy']);
        Route::post('/{idmenu}/files', [AdminMenuController::class, 'addFile']);
        Route::delete('/files/{idmenufile}', [AdminMenuController::class, 'deleteFile']);
        Route::post('/{idmenu}/access', [AdminMenuController::class, 'addAccess']);
        Route::delete('/access/{idmenuakses}', [AdminMenuController::class, 'deleteAccess']);
    });

    // Admin Hak Akses Routes (Admin only)
    Route::prefix('admin/hak-akses')->group(function () {
        Route::get('/modul-list', [App\Http\Controllers\Api\AdminHakAksesController::class, 'getModulList']);
        Route::get('/role-list', [App\Http\Controllers\Api\AdminHakAksesController::class, 'getRoleList']);
        Route::get('/menu-access', [App\Http\Controllers\Api\AdminHakAksesController::class, 'getMenuAccess']);
        Route::post('/save', [App\Http\Controllers\Api\AdminHakAksesController::class, 'saveAccess']);
    });
});

// Borang Akreditasi Routes (Akreditasi Old - untuk perbandingan)
require base_path('routes/borang.php');
