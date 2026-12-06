<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    @extends('plantilla')

    @section('titulo', 'Reforestación en el Estado de México')

    @section('contenido')
    <style>
        .intro-seccion {
            margin-bottom: 24px;
        }

        .intro-seccion p {
            color: var(--texto-secundario);
            font-size: 1.02rem;
            margin-bottom: 0;
        }

        .tarjeta-flex {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .tarjeta-texto {
            flex: 1;
        }

        .tarjeta-texto h3 {
            margin-bottom: 8px;
            font-size: 1.2rem;
            color: var(--bosque-oscuro);
        }

        .tarjeta-texto p {
            margin: 0 0 8px;
            color: var(--texto-principal);
            font-size: 0.96rem;
        }

        .tarjeta-texto p:last-child {
            margin-bottom: 0;
        }

        .tarjeta-texto ul {
            margin: 6px 0 10px;
            padding-left: 20px;
            color: var(--texto-principal);
            font-size: 0.96rem;
        }

        .tarjeta-texto li {
            margin-bottom: 5px;
        }

        .tarjeta-texto li:last-child {
            margin-bottom: 0;
        }

        .espacio-imagen {
            width: 240px;
            height: 175px;
            flex-shrink: 0;
            border-radius: 14px;
            overflow: hidden;
            border: 3px solid var(--menta-borde);
            background-color: #ffffff;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--texto-secundario);
            font-size: 0.85rem;
            font-weight: 700;
        }

        .espacio-imagen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            display: block;
        }

        @media (max-width: 650px) {
            .tarjeta-flex {
                flex-direction: column-reverse;
                align-items: stretch;
                gap: 16px;
            }

            .espacio-imagen {
                width: 100%;
                height: 210px;
                padding: 10px;
            }

            .espacio-imagen img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 8px;
                display: block;
            }
        }
    </style>

    <div class="intro-seccion">
        <h2>Reforestación en el Estado de México</h2>
        <p>
            El Estado de México reúne valles altos, zonas lacustres, laderas y bosques de montaña con climas templados y semifríos, heladas invernales y temporadas secas marcadas. Elegir especies nativas o bien adaptadas a cada región mexiquense —incluyendo municipios como Chalco— permite restaurar suelos, proteger cuencas y dar sombra duradera.
        </p>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>1. Fresno (<em>Fraxinus uhdei</em>)</h3>
                <p>
                    Árbol de rápido crecimiento y porte amplio, muy utilizado en zonas urbanas, parques, caminos y áreas del Valle de México y Chalco.
                </p>
                <ul>
                    <li><strong>Altura y sombra:</strong> Alcanza entre 15 y 25 metros con copa frondosa que refresca espacios abiertos.</li>
                    <li><strong>Resistencia:</strong> Soporta bien las heladas invernales y distintos tipos de suelo en el altiplano.</li>
                </ul>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/Fresno.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>2. Encino (<em>Quercus rugosa</em>)</h3>
                <p>
                    Especie clave de los bosques templados mexiquenses, fundamental para conservar la biodiversidad y la estabilidad del terreno.
                </p>
                <ul>
                    <li><strong>Raíces firmes:</strong> Su sistema radicular profundo ayuda a sujetar la tierra en laderas, cañadas y zonas cercanas a los cerros.</li>
                    <li><strong>Aporte ecológico:</strong> Favorece la infiltración del agua de lluvia y brinda refugio a fauna silvestre.</li>
                </ul>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/Encino.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>3. Capulín (<em>Prunus serotina</em>)</h3>
                <p>
                    Árbol frutal nativo muy cercano a la cultura y el paisaje del Estado de México, ideal para proyectos educativos y comunitarios.
                </p>
                <ul>
                    <li><strong>Atractivo para la fauna:</strong> Sus frutos alimentan y atraen aves locales durante su temporada.</li>
                    <li><strong>Uso escolar:</strong> Permite observar floración, fructificación y relación con polinizadores.</li>
                </ul>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/Capulín.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>4. Tronadora (<em>Tecoma stans</em>)</h3>
                <p>
                    Árbol pequeño o arbusto leñoso de vistosas flores amarillas, muy apreciado por su resistencia y bajo impacto en espacios reducidos.
                </p>
                <ul>
                    <li><strong>Espacios compactos:</strong> Ideal para patios chicos, jardineras o banquetas amplias sin levantar el piso.</li>
                    <li><strong>Clima y floración:</strong> Tolera bien el sol y las temporadas secas, aportando color y vida.</li>
                </ul>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/Tronadora.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>5. Cedro Blanco (<em>Cupressus lusitanica</em>)</h3>
                <p>
                    Conífera muy presente en zonas templadas y de montaña del Estado de México, útil para delimitar y proteger terrenos.
                </p>
                <ul>
                    <li><strong>Barrera natural:</strong> Funciona muy bien en linderos o perímetros para amortiguar el viento fuerte.</li>
                    <li><strong>Follaje perenne:</strong> Mantiene su verdor a lo largo del año y ayuda a dar privacidad.</li>
                </ul>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/Cedro-Blanco.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>
    @endsection
</body>

</html>