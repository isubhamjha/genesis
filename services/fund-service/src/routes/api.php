<?php

use App\Http\Controllers\FundController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['status' => 'ok', 'service' => 'fund']);
Route::get('/funds',       [FundController::class, 'index']);
Route::get('/funds/{id}',  [FundController::class, 'show']);
