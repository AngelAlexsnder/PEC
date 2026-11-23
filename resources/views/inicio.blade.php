<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoSchool</title>
</head>
<body>
    @extends('plantilla')

@section('titulo', 'Reforestación')

@section('contenido')
    <h2>¿Por qué es importante reforestar?</h2>
    <p>En el Valle de México y la zona oriente del Estado de México, el crecimiento urbano ha reducido las áreas verdes. Plantar árboles ayuda a recuperar el equilibrio ecológico.</p>

    <div class="tarjeta">
        <h3> Limpian el aire</h3>
        <p>Absorben dióxido de carbono (CO₂) y liberan oxígeno (O₂) limpio para todos.</p>
    </div>

    <div class="tarjeta">
        <h3> Protegen el suelo</h3>
        <p>Sus raíces evitan que la tierra se deslave o erosione con las lluvias fuertes.</p>
    </div>

    <div class="tarjeta">
        <h3> Ayudan al ciclo del agua</h3>
        <p>Facilitan que el agua de lluvia se filtre al subsuelo y recargue los mantos acuíferos.</p>
    </div>
@endsection
</body>
</html>