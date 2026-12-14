<?php

namespace App\Console\Commands;

use App\Models\Fuente;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportarFuentes extends Command
{
    protected $signature = 'fuentes:importar';
    protected $description = 'Importa las fuentes desde el Geoportal de Valencia';

    private const URL = 'https://geoportal.valencia.es/server/rest/services/OPENDATA/MedioAmbiente/MapServer/158/query';

    public function handle(): int
    {
        $response = Http::timeout(60)->get(self::URL, [
            'where' => '1=1',
            'outFields' => '*',
            'outSR' => 4326, // lat/lng directamente
            'f' => 'json',
        ]);

        $features = $response->json('features');

        if ($response->failed() || empty($features)) {
            $this->error('No se pudo obtener el JSON de la API.');
            return self::FAILURE;
        }

        $ahora = now();
        $filas = [];

        foreach ($features as $f) {
            $a = $f['attributes'];
            $lng = $f['geometry']['x'] ?? null;
            $lat = $f['geometry']['y'] ?? null;

            // Descarta coordenadas basura (la API devuelve y=0 en algunas fuentes)
            $valida = $lat !== null && $lng !== null
                && $lat > 39 && $lat < 40
                && $lng > -1 && $lng < 0;

            $filas[] = [
                'objectid'   => $a['objectid'],
                'codigo'     => $a['codigo'],
                'calle'      => $a['calle'],
                'foto_url'   => $a['foto'] ?? null,
                'latitud'    => $valida ? $lat : null,
                'longitud'   => $valida ? $lng : null,
                'activa'     => ! str_contains(mb_strtoupper($a['calle']), 'RETIRADA'),
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ];
        }

        foreach (array_chunk($filas, 300) as $lote) {
            Fuente::upsert(
                $lote,
                ['objectid'],
                ['codigo', 'calle', 'foto_url', 'latitud', 'longitud', 'activa', 'updated_at']
            );
        }

        $this->info(count($filas) . ' fuentes importadas.');
        return self::SUCCESS;
    }
}
