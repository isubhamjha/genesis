<?php

use App\Http\Controllers\AmcController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['status' => 'ok', 'service' => 'amc']);
Route::get('/amcs',       [AmcController::class, 'index']);
Route::get('/amcs/{id}',  [AmcController::class, 'show']);
