<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escuela</title>
</head>
<body>
    @extends('plantilla')

@section('titulo', 'En mi Escuela')

@section('contenido')
    <h2>Reforestación en las Escuelas</h2>
    <p>Tener árboles en los planteles educativos mejora el clima del patio, da sombra y permite aprender sobre el cuidado ambiental en comunidad.</p>


    <div class="tarjeta">
        <h3>¿Qué árboles elegir para una escuela?</h3>
        <ul>
            <li><strong>Raíces tranquilas:</strong> Que no rompan banquetas ni bardas.</li>
            <li><strong>Buena sombra:</strong> Ideales para refrescar las áreas de descanso.</li>
            <li><strong>Fáciles de cuidar:</strong> Especies de la región que resistan el clima local.</li>
        </ul>
    </div>

    <div class="tarjeta">
        <h3>El cuidado después de plantar</h3>
        <p>Segun datos de <strong>PROBOSQUE</strong> y <strong>CONAFOR</strong>, muchos árboles mueren si se abandonan tras plantarlos. Por eso es importante organizar equipos escolares para regarlos y cuidarlos.</p>
    </div>
@endsection
</body>
</html>