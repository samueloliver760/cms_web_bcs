<?php

use App\Http\Controllers\AwardController;
use App\Http\Controllers\AwardingController;
use App\Http\Controllers\CeremonyController;
use App\Http\Controllers\GenerateNCController;
use App\Http\Controllers\PerformanceOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/performance_order', [PerformanceOrderController::class, 'convert']);
Route::get('/awarding', [AwardingController::class, 'convert']);
Route::get('/ceremony', [CeremonyController::class, 'convert']);
Route::get('/noncompe_slide', [GenerateNCController::class, 'convert']);
