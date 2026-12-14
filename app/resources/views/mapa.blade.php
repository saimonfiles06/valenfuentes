<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fuentes de Valencia</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }

        #mapa {
            height: 100%;
        }

        .popup-foto {
            width: 200px;
            max-width: 100%;
            margin-top: 6px;
            display: block;
        }
    </style>
</head>

<body>
    <div id="mapa"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const mapa = L.map('mapa').setView([39.4699, -0.3763], 13);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(mapa);

        fetch('/fuentes')
            .then(r => r.json())
            .then(fuentes => {
                const puntos = [];

                fuentes.forEach(f => {
                    const contenido = document.createElement('div');

                    const titulo = document.createElement('strong');
                    titulo.textContent = f.calle;
                    contenido.appendChild(titulo);

                    const codigo = document.createElement('div');
                    codigo.textContent = 'Código: ' + f.codigo;
                    contenido.appendChild(codigo);

                    if (f.foto_url) {
                        const img = document.createElement('img');
                        img.src = f.foto_url;
                        img.alt = f.calle;
                        img.className = 'popup-foto';
                        img.loading = 'lazy';
                        contenido.appendChild(img);
                    }

                    L.marker([f.latitud, f.longitud]).bindPopup(contenido).addTo(mapa);
                    puntos.push([f.latitud, f.longitud]);
                });

                if (puntos.length) mapa.fitBounds(puntos, {
                    padding: [30, 30]
                });
            });
    </script>
</body>

</html>