<?php

/**
 * Borang Routes
 * 
 * Routes for accreditation criteria filling (borang) operations
 * 
 * Place this in: routes/web.php or routes/api.php
 * 
 * Usage:
 * - Web routes: Include in routes/web.php with Route::group()
 * - API routes: Include in routes/api.php with Route::group()
 */

use App\Http\Controllers\BorangController;
use Illuminate\Support\Facades\Route;

// ============================================================================
// BORANG ROUTES - Web Routes (for displaying forms)
// ============================================================================

Route::middleware(['auth', 'verified'])->group(function () {

    // Display borang form for a specific criteria
    Route::get(
        '/borang/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}',
        [BorangController::class, 'show']
    )
        ->name('borang.show');

    // Get all borang data for a period and unit
    Route::get(
        '/borang/data/{periodebanpt}/{kodeunit}',
        [BorangController::class, 'getByPeriodAndUnit']
    )
        ->name('borang.getByPeriodAndUnit');
});

// ============================================================================
// BORANG ROUTES - API Routes (for AJAX operations)
// ============================================================================

Route::middleware(['auth', 'verified'])->prefix('api/borang')->group(function () {

    // Store/update borang data
    Route::post(
        '/store',
        [BorangController::class, 'store']
    )
        ->name('api.borang.store');

    // Delete specific borang data
    Route::delete(
        '/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}',
        [BorangController::class, 'destroy']
    )
        ->name('api.borang.destroy');

    // Copy borang data from previous period
    Route::post(
        '/copy-from-previous-period',
        [BorangController::class, 'copyFromPreviousPeriod']
    )
        ->name('api.borang.copyFromPreviousPeriod');

    // Delete all borang data for a period and unit
    Route::delete(
        '/delete-all',
        [BorangController::class, 'deleteAll']
    )
        ->name('api.borang.deleteAll');

    // Get all borang data for a period and unit (API version)
    Route::get(
        '/data/{periodebanpt}/{kodeunit}',
        [BorangController::class, 'getByPeriodAndUnit']
    )
        ->name('api.borang.getByPeriodAndUnit');
});

// ============================================================================
// ALTERNATIVE: Grouped Routes (if you prefer this structure)
// ============================================================================

/*
Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('borang')->group(function () {
        
        // Web routes
        Route::get('/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}', 
            [BorangController::class, 'show'])
            ->name('borang.show');

        Route::get('/data/{periodebanpt}/{kodeunit}', 
            [BorangController::class, 'getByPeriodAndUnit'])
            ->name('borang.getByPeriodAndUnit');

        // API routes
        Route::post('/store', 
            [BorangController::class, 'store'])
            ->name('borang.store');

        Route::delete('/{periodebanpt}/{kodebanpt}/{kodeunit}/{nobutir}', 
            [BorangController::class, 'destroy'])
            ->name('borang.destroy');

        Route::post('/copy-from-previous-period', 
            [BorangController::class, 'copyFromPreviousPeriod'])
            ->name('borang.copyFromPreviousPeriod');

        Route::delete('/delete-all', 
            [BorangController::class, 'deleteAll'])
            ->name('borang.deleteAll');
    });
});
*/
