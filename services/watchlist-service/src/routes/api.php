<?php

use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['status' => 'ok', 'service' => 'watchlist']);

Route::middleware('jwt')->group(function () {
    Route::get('/watchlist',                [WatchlistController::class, 'index']);
    Route::post('/watchlist/{fund_id}',     [WatchlistController::class, 'add']);
    Route::delete('/watchlist/{fund_id}',   [WatchlistController::class, 'remove']);
});
