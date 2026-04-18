<?php

use App\Http\Controllers\AirPermeability\AirPermeabilityWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AirPermeabilityWebController::class, 'index'])->name('air-permeability.dashboard');

Route::prefix('air-permeability')->name('air-permeability.')->group(function (): void {
    Route::post('sessions', [AirPermeabilityWebController::class, 'createSession'])->name('sessions.create');
    Route::post('sessions/switch', [AirPermeabilityWebController::class, 'switchSession'])->name('sessions.switch');
    Route::post('parameters', [AirPermeabilityWebController::class, 'storeParameters'])->name('parameters.store');
    Route::post('calculate', [AirPermeabilityWebController::class, 'calculate'])->name('calculate');
    Route::post('specifications', [AirPermeabilityWebController::class, 'storeSpecification'])->name('specifications.store');
    Route::delete('history', [AirPermeabilityWebController::class, 'clearHistory'])->name('history.clear');
    Route::post('export', [AirPermeabilityWebController::class, 'export'])->name('export');
});
