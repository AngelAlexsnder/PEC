<!DOCTYPE html>
<html lang="en">

<head>
    @extends('plantilla')

    @section('titulo', 'En mi Escuela')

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
            gap: 20px;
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
            margin-bottom: 6px;
        }

        .tarjeta-texto li:last-child {
            margin-bottom: 0;
        }

        .espacio-imagen {
            width: 190px;
            height: 140px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            border: 2px dashed var(--menta-borde);
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--texto-secundario);
            font-size: 0.82rem;
            font-weight: 700;
            padding: 8px;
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
        <h2>Reforestación en el CBTa</h2>
        <p> La reforestación escolar consiste en plantar, proteger y dar seguimiento a árboles dentro o en las inmediaciones del plantel para crear patios más frescos, fortalecer la cultura ambiental y convertir el entorno educativo en un laboratorio vivo para los estudiantes.<br>
            El CBTA No. 35 "Leona Vicario" realiza jornadas de reforestación, prácticas de campo y talleres ambientales tanto en su plantel principal en Valle de Chalco como en su extensión de La Magdalena Contreras
        </p>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>1. ¿Qué árboles elegir para una escuela?</h3>
                <p>
                    Elegir bien la especie desde el principio evita daños a la infraestructura escolar y asegura que el árbol crezca sano durante muchos años:
                </p>
                <ul>
                    <li><strong>Raíces tranquilas:</strong> Especies con sistema radicular controlado para no levantar banquetas, pisos, tuberías ni bardas perimetrales.</li>
                    <li><strong>Buena sombra:</strong> Copas amplias y frondosas ideales para refrescar áreas de descanso, pasillos y canchas durante las horas de mayor calor.</li>
                    <li><strong>Adaptados al entorno:</strong> Árboles acordes al clima, altitud y tipo de suelo de la región para reducir el riesgo de plagas o estrés hídrico.</li>
                </ul>
                <p>
                    También conviene considerar que no suelten exceso de espinas o frutos pesados en zonas de alto tránsito estudiantil.
                </p>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/tipos-arboles.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>2. El cuidado después de plantar</h3>
                <p>
                    Según experiencias y recomendaciones de instituciones como <strong>PROBOSQUE</strong> y la <strong>CONAFOR</strong>, una gran parte de los árboles plantados se pierden cuando no reciben seguimiento después de la jornada de siembra.
                </p>
                <p>
                    Por ello, lo ideal es organizar brigadas o turnos entre grupos y docentes para realizar riegos oportunos (sobre todo en temporada seca), proteger los tallos de golpes o maleza invasora y revisar periódicamente la humedad del suelo.
                </p>
                <p>
                    Un árbol bien cuidado en sus primeros meses tiene muchas más probabilidades de sobrevivir y aportar sombra real a la comunidad escolar.
                </p>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/cuidado-plantas.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-flex">
            <div class="tarjeta-texto">
                <h3>3. Aprendizaje práctico y participación estudiantil</h3>
                <p>
                    Trabajar áreas verdes en el CBTa permite conectar la teoría con la práctica: medir crecimiento, observar insectos benéficos, preparar composta y documentar el avance de cada zona reforestada.
                </p>
                <p>
                    Cuando el alumnado participa de forma activa, el cuidado del plantel deja de ser una obligación aislada y se convierte en un orgullo compartido.
                </p>
            </div>
            <div class="espacio-imagen">
                <img src="{{ asset('img/aprendizaje.jpe') }}" alt="Árboles purificando el aire">
            </div>
        </div>
    </div>
    @endsection
    </body>

</html>