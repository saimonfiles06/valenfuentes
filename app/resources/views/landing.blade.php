<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fuentes de Valencia · Encuentra agua cerca de ti</title>
    <meta name="description" content="Mapa de las fuentes de agua potable de la ciudad de Valencia, a partir de los datos abiertos del Ayuntamiento.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>

<body>

    <header class="hero">
        <span class="onda onda-1" aria-hidden="true"></span>
        <span class="onda onda-2" aria-hidden="true"></span>
        <span class="onda onda-3" aria-hidden="true"></span>

        <div class="hero-contenido">
            <p class="etiqueta">Proyecto de datos abiertos</p>
            <h1>Agua fresca,<br>a la vuelta de la esquina</h1>
            <p class="subtitulo">
                Todas las fuentes de agua potable de Valencia en un solo mapa.
                Busca la más cercana, mira su foto y tira la botella de plástico.
            </p>

            <div class="hero-acciones">
                <a class="boton" href="{{ route('mapa') }}">Ver el mapa de fuentes</a>
                <a class="boton boton-secundario" href="{{ route('listado') }}">Ver el listado</a>
                <p class="dato"><strong>{{ number_format($total, 0, ',', '.') }}</strong> fuentes en servicio</p>
            </div>
        </div>
    </header>

    <main>
        <section class="seccion" aria-labelledby="titulo-pasos">
            <h2 id="titulo-pasos">Cómo funciona</h2>
            <ol class="pasos">
                <li>
                    <span class="numero">1</span>
                    <h3>Datos abiertos</h3>
                    <p>Los puntos salen del Geoportal del Ayuntamiento de València, que publica la ubicación de cada fuente.</p>
                </li>
                <li>
                    <span class="numero">2</span>
                    <h3>Base de datos propia</h3>
                    <p>Se importan a una base de datos con Laravel y se limpian: sin fuentes retiradas ni coordenadas erróneas.</p>
                </li>
                <li>
                    <span class="numero">3</span>
                    <h3>Un punto por fuente</h3>
                    <p>Cada fuente aparece en el mapa con su calle, su código y una fotografía para reconocerla.</p>
                </li>
            </ol>
        </section>

        <section class="llamada">
            <h2>¿Tienes sed?</h2>
            <div class="llamada-botones">
                <a class="boton boton-oscuro" href="{{ route('mapa') }}">Abrir el mapa</a>
                <a class="boton boton-contorno" href="{{ route('listado') }}">Consultar el listado</a>
            </div>
        </section>
    </main>

    <footer class="pie">
        <p>Datos: Ajuntament de València · Geoportal, datos abiertos. Mapa base © colaboradores de OpenStreetMap.</p>
    </footer>

</body>

</html>