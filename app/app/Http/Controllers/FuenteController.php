<?php

namespace App\Http\Controllers;

use App\Models\Fuente;
use Illuminate\Http\Request;

class FuenteController extends Controller
{
    public function landing()
    {
        $total = Fuente::where('activa', true)
            ->whereNotNull('latitud')
            ->whereNotNull('longitud')
            ->count();

        return view('landing', compact('total'));
    }

    public function mapa()
    {
        return view('mapa');
    }

    public function lista(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $fuentes = Fuente::query()
            ->where('activa', true)
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $query->where(function ($w) use ($like) {
                    $w->where('calle', 'like', $like)
                        ->orWhere('codigo', 'like', $like);
                });
            })
            ->orderBy('calle')
            ->orderBy('codigo')
            ->paginate(25)
            ->withQueryString();

        return view('listado', compact('fuentes', 'q'));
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
