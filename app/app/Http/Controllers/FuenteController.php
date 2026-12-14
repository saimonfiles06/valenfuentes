<?php

namespace App\Http\Controllers;

use App\Models\Fuente;

class FuenteController extends Controller
{
    public function mapa()
    {
        return view('mapa');
    }

    public function listado()
    {
        return Fuente::query()
            ->where('activa', true)
            ->whereNotNull('latitud')
            ->whereNotNull('longitud')
            ->get(['id', 'codigo', 'calle', 'foto_url', 'latitud', 'longitud']);
    }
}
