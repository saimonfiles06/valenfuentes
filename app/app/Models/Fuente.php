<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fuente extends Model
{
    protected $table = 'fuentes';

    protected $fillable = [
        'objectid',
        'codigo',
        'calle',
        'foto_url',
        'latitud',
        'longitud',
        'activa',
    ];

    protected $casts = [
        'latitud' => 'float',
        'longitud' => 'float',
        'activa' => 'boolean',
    ];
}
