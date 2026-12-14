<?php

use App\Http\Controllers\FuenteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FuenteController::class, 'mapa']);
Route::get('/fuentes', [FuenteController::class, 'listado']);
