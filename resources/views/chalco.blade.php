<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chalco</title>
</head>
<body>
    @extends('plantilla')

@section('titulo', 'Árboles en Chalco')

@section('contenido')
    <h2>¿Qué plantar en Chalco, Estado de México?</h2>
    <p>Chalco tiene suelos de origen volcánico y lacustre, con un clima templado donde hay heladas en invierno y épocas secas. Por eso debemos plantar árboles nativos o bien adaptados:</p>

    <div class="tarjeta">
        <h3> Fresno (<em>Fraxinus uhdei</em>)</h3>
        <p>Crece de 15 a 25 metros, da muy buena sombra y soporta bien las heladas del Valle de Chalco.</p>
    </div>

    <div class="tarjeta">
        <h3> Encino (<em>Quercus rugosa</em>)</h3>
        <p>Tiene raíces profundas y es ideal para laderas o zonas cercanas a los cerros.</p>
    </div>

    <div class="tarjeta">
        <h3> Capulín (<em>Prunus serotina</em>)</h3>
        <p>Árbol frutal nativo que atrae aves locales; muy bueno para proyectos escolares.</p>
    </div>

    <div class="tarjeta">
        <h3> Tronadora (<em>Tecoma stans</em>)</h3>
        <p>Árbol pequeño de flores amarillas, perfecto para patios chicos porque no daña el piso.</p>
    </div>

    <div class="tarjeta">
        <h3> Cedro Blanco (<em>Cupressus lusitanica</em>)</h3>
        <p>Sirve muy bien para poner en las orillas de la escuela y frenar el viento fuerte.</p>
    </div>
@endsection
</body>
</html>