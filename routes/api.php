<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionLogController;
use App\Http\Controllers\ProductionPlanController;
use App\Http\Controllers\ProductionOrderController;
use App\Http\Controllers\ProductionReportController;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

Route::prefix('products')->middleware(['auth:sanctum', 'unit:ppic'])->group(function () {
    Route::get('/', [ProductController::class, 'index'])->middleware(['role:staff']);
});

Route::prefix('production-plans')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [ProductionPlanController::class, 'index']);
    Route::post('/', [ProductionPlanController::class, 'store'])->middleware(['role:staff', 'unit:ppic']);
    Route::post('/{id}/submit', [ProductionPlanController::class, 'submit'])->middleware(['role:staff', 'unit:ppic']);
    Route::post('/{id}/approve', [ProductionPlanController::class, 'approve'])->middleware(['role:manager', 'unit:produksi']);
    Route::post('/{id}/reject', [ProductionPlanController::class, 'reject'])->middleware(['role:manager', 'unit:produksi']);
    Route::delete('/{id}', [ProductionPlanController::class, 'destroy'])->middleware(['role:staff', 'unit:ppic']);
});

Route::prefix('production-orders')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [ProductionOrderController::class, 'index']);
    Route::get('/{id}', [ProductionOrderController::class, 'show']);

    // hanya staff produksi
    Route::post('/{id}/start', [ProductionOrderController::class, 'start'])
        ->middleware(['role:staff', 'unit:produksi']);

    Route::post('/{id}/complete', [ProductionOrderController::class, 'complete'])
        ->middleware(['role:staff', 'unit:produksi']);
});

Route::prefix('production-logs')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [ProductionLogController::class, 'index'])
        ->middleware(['role:manager', 'unit:produksi']);
});

Route::prefix('production-reports')->middleware(['auth:sanctum'])->group(function () {
    // laporan periodik (mingguan / bulanan)
    Route::get('/', [ProductionReportController::class, 'index']);

    // laporan per order (detail)
    Route::get('/order/{id}', [ProductionReportController::class, 'showOrder']);
});
