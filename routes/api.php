<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsItemController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ExportController;

/*
|--------------------------------------------------------------------------
| API Routes — Public Pulse Map
|--------------------------------------------------------------------------
*/

// ─── Public Analytics (no auth required for read) ────────────────
Route::prefix('analytics')->group(function () {
    Route::get('summary', [AnalyticsController::class, 'summary']);
    Route::get('by-topic', [AnalyticsController::class, 'byTopic']);
    Route::get('by-region', [AnalyticsController::class, 'byRegion']);
    Route::get('by-sentiment', [AnalyticsController::class, 'bySentiment']);
    Route::get('top-outlets', [AnalyticsController::class, 'topOutlets']);
});

// ─── Public news items (Published only by default) ───────────────
Route::get('news-items', [NewsItemController::class, 'index']);
Route::get('news-items/{newsItem}', [NewsItemController::class, 'show']);

// ─── Exports ─────────────────────────────────────────────────────
Route::get('exports/csv', [ExportController::class, 'csv']);

// ─── Admin Routes (protect with Sanctum in production) ───────────
Route::prefix('news-items')->group(function () {
    Route::post('/', [NewsItemController::class, 'store']);
    Route::put('{newsItem}', [NewsItemController::class, 'update']);
    Route::delete('{newsItem}', [NewsItemController::class, 'destroy']);

    // Status transitions
    Route::post('{newsItem}/submit-review', [NewsItemController::class, 'submitReview']);
    Route::post('{newsItem}/request-revision', [NewsItemController::class, 'requestRevision']);
    Route::post('{newsItem}/approve', [NewsItemController::class, 'approve']);
    Route::post('{newsItem}/publish', [NewsItemController::class, 'publish']);
    Route::post('{newsItem}/archive', [NewsItemController::class, 'archive']);
});
