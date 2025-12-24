<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClimaController;

Route::get('/', function () {
    return redirect()->route('clima.index');
});

Route::get('/clima', [ClimaController::class, 'index'])->name('clima.index');
Route::post('/clima/consultar', [ClimaController::class, 'consultar'])->name('clima.consultar');
Route::get('/clima/temperatura', [ClimaController::class, 'obtenerTemperatura'])->name('clima.temperatura');
