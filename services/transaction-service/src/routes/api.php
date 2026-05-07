<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['status' => 'ok', 'service' => 'transaction']);

Route::middleware('jwt')->group(function () {
    Route::get('/transactions',  [TransactionController::class, 'index']);
    Route::post('/transactions', [TransactionController::class, 'store']);
});
