<?php

use App\Http\Controllers\FuenteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FuenteController::class, 'landing'])->name('inicio');
Route::get('/mapa', [FuenteController::class, 'mapa'])->name('mapa');
Route::get('/listado', [FuenteController::class, 'lista'])->name('listado');
Route::get('/fuentes', [FuenteController::class, 'listado']);
