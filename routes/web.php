<?php

use App\Http\Controllers\cargarController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [cargarController::class, 'inicio'])->name('inicio');
    Route::post('/excel_cargado', [cargarController::class, 'cargar_excel'])->name('cargar.excel');
    Route::get('/trabajador_detalle/{trabajador}', [cargarController::class,'detalle_trabajador'])->name('detalle.trabajador');
    Route::get('/trabajador_detalle/{id_trabajador}/horas/{fecha}', [cargarController::class,'horas_trabajadas'])->name('horas.trabajadas');
});
