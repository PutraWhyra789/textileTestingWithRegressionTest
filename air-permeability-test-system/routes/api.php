<?php

use App\Http\Controllers\AirPermeability\ExportReportController;
use App\Http\Controllers\AirPermeability\SpecificationController;
use App\Http\Controllers\AirPermeability\TestHistoryController;
use App\Http\Controllers\AirPermeability\TestParameterController;
use Illuminate\Support\Facades\Route;

Route::prefix('air-permeability')->group(function (): void {
    Route::post('sessions', [TestParameterController::class, 'createSession']);

    Route::prefix('sessions/{session}')->group(function (): void {
        Route::post('parameters', [TestParameterController::class, 'store']);
        Route::post('calculate', [TestParameterController::class, 'calculate']);
        Route::post('specifications', [SpecificationController::class, 'store']);
        Route::get('history', [TestHistoryController::class, 'index']);
        Route::delete('history', [TestHistoryController::class, 'destroy']);
        Route::post('export', [ExportReportController::class, 'store']);
    });
});
