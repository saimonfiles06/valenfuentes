<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listado de fuentes · Fuentes de Valencia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/listado.css') }}">
</head>

<body>

    <header class="cabecera">
        <nav class="nav" aria-label="Principal">
            <a href="{{ route('inicio') }}">← Inicio</a>
            <a href="{{ route('mapa') }}">Ver el mapa</a>
        </nav>
        <h1>Listado de fuentes</h1>
    </header>

    <main class="contenedor">
        <form class="buscador" method="GET" action="{{ route('listado') }}" role="search">
            <label for="q" class="sr-only">Buscar por calle o código</label>
            <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Busca por calle o código…">
            <button type="submit">Buscar</button>
            @if ($q !== '')
            <a class="limpiar" href="{{ route('listado') }}">Limpiar</a>
            @endif
        </form>

        <p class="resumen">
            @if ($q !== '')
            {{ number_format($fuentes->total(), 0, ',', '.') }} resultados para «{{ $q }}»
            @else
            {{ number_format($fuentes->total(), 0, ',', '.') }} fuentes en servicio
            @endif
        </p>

        @if ($fuentes->count())
        <div class="tabla-caja">
            <table>
                <caption class="sr-only">Fuentes de agua potable de Valencia</caption>
                <thead>
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Calle</th>
                        <th scope="col">Código</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fuentes as $f)
                    <tr>
                        <td>
                            <div class="foto-caja">
                                @if ($f->foto_url)
                                <img src="{{ $f->foto_url }}" ... onerror="this.hidden = true; this.nextElementSibling.hidden = false;">
                                <i class="bi bi-water foto-icono" aria-hidden="true" hidden></i>
                                @else
                                <i class="bi bi-water foto-icono" aria-hidden="true"></i>
                                <span class="sr-only">Sin fotografía</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $f->calle }}</td>
                        <td>{{ $f->codigo }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <nav class="paginacion" aria-label="Paginación">
            {{ $fuentes->links('pagination::bootstrap-4') }}
        </nav>
        @else
        <p class="vacio">No hay ninguna fuente que coincida con tu búsqueda.</p>
        @endif
    </main>

</body>

</html>