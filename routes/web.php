<?php

use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VehicleController::class, 'index'])->name('vehicles.index');

Route::prefix('vehicles')->group(function () {
    Route::post('/store', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::post('/{vehicle}/salida', [VehicleController::class, 'registrarSalida'])->name('vehicles.salida');
    Route::get('/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/{vehicle}/update', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/{vehicle}/destroy', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
});