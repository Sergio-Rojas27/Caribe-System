<?php

use App\Http\Controllers\CitaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Reserva pública desde la página principal (visitantes o usuarios autenticados)
Route::post('/citas/publica', [CitaController::class, 'storePublic'])->name('citas.publica');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Vehículos (actualización en tiempo real)
    Route::patch('/vehiculo/kilometraje', [VehiculoController::class, 'updateKilometraje'])->name('vehiculo.kilometraje');
    Route::post('/vehiculo/{vehiculo}/reposicion', [VehiculoController::class, 'registrarReposicion'])->name('vehiculo.reposicion');
    Route::patch('/vehiculo/{vehiculo}', [VehiculoController::class, 'update'])->name('vehiculo.update');

    // Citas en taller (actualización en tiempo real)
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::patch('/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');
});

require __DIR__.'/auth.php';
