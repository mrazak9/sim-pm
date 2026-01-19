<?php

use App\Http\Controllers\Api\BorangController;
use App\Http\Controllers\Api\BorangMappingController;
use App\Http\Controllers\Api\BorangSyncController;
use App\Http\Controllers\Api\PenilaianBorangController;
use App\Http\Controllers\Api\PeriodeBANPTController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Borang Akreditasi Routes
|--------------------------------------------------------------------------
|
| Routes untuk fitur borang akreditasi (akreditasi_old)
| Digunakan untuk perbandingan dengan sistem akreditasi yang sudah ada
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // Periode BANPT Routes
    Route::prefix('periode-banpt')->group(function () {
        // Get borang editions (must be before /{periodebanpt})
        Route::get('/editions/list', [PeriodeBANPTController::class, 'getEditions']);

        // Get all mapping data (units, editions, settings) in one request
        Route::get('/{periodebanpt}/mapping-data/{kodelevel?}', [PeriodeBANPTController::class, 'getMappingData']);

        // Get all periode
        Route::get('/', [PeriodeBANPTController::class, 'index']);

        // Create periode
        Route::post('/', [PeriodeBANPTController::class, 'store']);

        // Get single periode
        Route::get('/{periodebanpt}', [PeriodeBANPTController::class, 'show']);

        // Update periode
        Route::put('/{periodebanpt}', [PeriodeBANPTController::class, 'update']);

        // Delete periode
        Route::delete('/{periodebanpt}', [PeriodeBANPTController::class, 'destroy']);

        // Get units for periode
        Route::get('/{periodebanpt}/units', [PeriodeBANPTController::class, 'getUnits']);

        // Get unit settings
        Route::get('/{periodebanpt}/units/{kodeunit}/settings', [PeriodeBANPTController::class, 'getUnitSettings']);

        // Save unit settings
        Route::post('/{periodebanpt}/units/{kodeunit}/settings', [PeriodeBANPTController::class, 'saveUnitSettings']);

        // Delete unit settings
        Route::delete('/{periodebanpt}/units/{kodeunit}/settings', [PeriodeBANPTController::class, 'deleteUnitSettings']);

        // Delete all settings for periode
        Route::delete('/{periodebanpt}/settings', [PeriodeBANPTController::class, 'deleteAllSettings']);
    });

    // Borang Data Routes
    Route::prefix('borang')->group(function () {
        // Get errors list
        Route::get('/errors', [BorangController::class, 'getErrors']);

        // Get list pengisian
        Route::get('/list-pengisian', [BorangController::class, 'getListPengisian']);

        // Get periode list
        Route::get('/periode/list', [BorangController::class, 'getPeriodeList']);

        // Get edisi by periode (must be before /{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir})
        Route::get('/periode/{periodebanpt}/editions', [BorangController::class, 'getEditionsByPeriode']);

        // Get edisi by periode
        Route::get('/periode/{periodebanpt}/edisi', [BorangController::class, 'getEdisiByPeriode']);

        // Get units by periode and edisi
        Route::get('/periode/{periodebanpt}/edisi/{kodebanpt}/units', [BorangController::class, 'getUnitsByPeriodeAndEdisi']);

        // Get butir by edisi
        Route::get('/edisi/{kodebanpt}/butir', [BorangController::class, 'getButirByEdisi']);

        // Get structure for edition (NEW - Phase 1)
        Route::get('/{kodebanpt}/structure', [BorangController::class, 'getStructure']);

        // Get status pengisian
        Route::get('/status/{periodebanpt}/{kodeunit}/{kodebanpt}', [BorangController::class, 'getStatusPengisian']);

        // Get next butir
        Route::get('/next-butir/{kodebanpt}/{nobutir}', [BorangController::class, 'getNextButir']);

        // Get prev butir
        Route::get('/prev-butir/{kodebanpt}/{nobutir}', [BorangController::class, 'getPrevButir']);

        // Get borang form
        Route::get('/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}', [BorangController::class, 'show']);

        // Store/update borang data
        Route::post('/store', [BorangController::class, 'store']);

        // Delete borang data
        Route::delete('/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}', [BorangController::class, 'destroy']);

        // Get all data for periode and unit
        Route::get('/data/{periodebanpt}/{kodeunit}', [BorangController::class, 'getByPeriodeAndUnit']);

        // Copy from previous periode
        Route::post('/copy-from-previous-periode', [BorangController::class, 'copyFromPreviousPeriode']);

        // Delete all data
        Route::post('/delete-all', [BorangController::class, 'deleteAll']);

        // Pull data from external source
        Route::post('/pull-data', [BorangController::class, 'pullData']);

        // Validation & Lock (Phase 6)
        Route::post('/validate', [BorangController::class, 'validateBorang']);
        Route::post('/lock', [BorangController::class, 'lockBorang']);
        Route::post('/unlock', [BorangController::class, 'unlockBorang']);
        Route::get('/lock-status/{periodebanpt}/{kodeunit}/{kodebanpt}', [BorangController::class, 'getLockStatus']);
    });

    // Borang Mapping Routes
    Route::prefix('borang-mapping')->group(function () {
        // Get all editions (must be before /{kodebanpt})
        Route::get('/editions/list', [BorangMappingController::class, 'getEditions']);

        // Get butir by edition (must be before /{kodebanpt}/{nobutir})
        Route::get('/butir/{kodebanpt}', [BorangMappingController::class, 'getButirByEdition']);

        // Get answer types (must be before /{kodebanpt})
        Route::get('/answer-types/list', [BorangMappingController::class, 'getAnswerTypes']);

        // Get edition detail (units + mapping stats)
        Route::get('/edition/{kodebanpt}/detail', [BorangMappingController::class, 'getEditionDetail']);

        // Get mappings by edition (must be before /{kodebanpt}/{nobutir})
        Route::get('/edition/{kodebanpt}', [BorangMappingController::class, 'getByEdition']);

        // Test query (must be before /{kodebanpt}/{nobutir})
        Route::post('/test-query', [BorangMappingController::class, 'testQuery']);

        // Get all mappings
        Route::get('/', [BorangMappingController::class, 'index']);

        // Get data count for mapping (must be before /{kodebanpt}/{nobutir})
        Route::get('/{kodebanpt}/{nobutir}/data-count', [BorangMappingController::class, 'getDataCount']);

        // Delete all data for mapping (must be before /{kodebanpt}/{nobutir})
        Route::delete('/{kodebanpt}/{nobutir}/data', [BorangMappingController::class, 'deleteAllData']);

        // Get mapping by edition and butir
        Route::get('/{kodebanpt}/{nobutir}', [BorangMappingController::class, 'show']);

        // Create mapping
        Route::post('/', [BorangMappingController::class, 'store']);

        // Update mapping
        Route::put('/{kodebanpt}/{nobutir}', [BorangMappingController::class, 'update']);

        // Delete mapping
        Route::delete('/{kodebanpt}/{nobutir}', [BorangMappingController::class, 'destroy']);
    });

    // Penilaian Borang Routes
    Route::prefix('penilaian-borang')->group(function () {
        Route::get('/', [PenilaianBorangController::class, 'index']);
        Route::get('/periode/list', [PenilaianBorangController::class, 'getPeriodeList']);
        Route::get('/spmi/list', [PenilaianBorangController::class, 'getSpmiList']);
        Route::get('/detail', [PenilaianBorangController::class, 'getDetail']);
        Route::get('/butir/detail', [PenilaianBorangController::class, 'getButirDetail']);
        Route::post('/pegawai/nama', [PenilaianBorangController::class, 'getPegawaiNames']);
    });

    // Borang Sync Log Routes
    Route::prefix('borang-sync')->group(function () {
        // Get all sync logs
        Route::get('/', [BorangSyncController::class, 'index']);

        // Get sync log by id
        Route::get('/{id}', [BorangSyncController::class, 'show']);

        // Get latest sync log
        Route::get('/latest/get', [BorangSyncController::class, 'getLatest']);

        // Get sync statistics
        Route::get('/statistics/get', [BorangSyncController::class, 'getStatistics']);

        // Get sync logs by periode and unit
        Route::get('/logs/by-periode-unit', [BorangSyncController::class, 'getByPeriodeAndUnit']);

        // Get sync types
        Route::get('/types/list', [BorangSyncController::class, 'getSyncTypes']);

        // Get statuses
        Route::get('/statuses/list', [BorangSyncController::class, 'getStatuses']);

        // Get successful syncs
        Route::get('/successful/list', [BorangSyncController::class, 'getSuccessful']);

        // Get failed syncs
        Route::get('/failed/list', [BorangSyncController::class, 'getFailed']);
    });
});

