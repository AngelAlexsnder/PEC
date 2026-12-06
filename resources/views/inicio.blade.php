<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoSchool</title>
</head>
@extends('plantilla')
@section('titulo', 'Importancia de la Reforestación')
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

    /* Estructura interna de tarjeta con espacio para imagen */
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

    .espacio-imagen img {
        width: 150%;
        height: 100%;
        object-fit: cover;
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
    <h2>¿Por qué es importante reforestar?</h2>
    <p>
        La importancia de la reforestación es un tema crucial en nuestro mundo actual. La deforestación, una de las mayores amenazas que enfrentamos, ha desencadenado problemas ambientales como el cambio climático y la pérdida de biodiversidad. Sin embargo, existe una solución poderosa y tangible: la reforestación. En el Valle de México y gran parte del Estado de México, el crecimiento urbano, los incendios forestales y la pérdida de áreas verdes han alterado el equilibrio natural. Reforestar no solo significa plantar árboles, sino recuperar ecosistemas completos que sostienen nuestra salud, el clima y el agua de toda la comunidad.
    </p>
</div>

<div class="tarjeta">
    <div class="tarjeta-flex">
        <div class="tarjeta-texto">
            <h3>Limpian el aire y regulan el clima</h3>
            <p>
                A través de la fotosíntesis, los árboles absorben grandes cantidades de dióxido de carbono (CO₂) —uno de los principales gases causantes del calentamiento global— y liberan oxígeno limpio (O₂).
            </p>
            <p>
                Además, sus hojas atrapan polvo, humo y partículas suspendidas (PM10 y PM2.5), mientras su sombra reduce hasta en varios grados el efecto de "isla de calor" en calles, patios y zonas urbanas.
            </p>
        </div>
        <div class="espacio-imagen">
            <img src="{{ asset('img/aire-limpio.jpe') }}" alt="Árboles purificando el aire">
        </div>
    </div>
</div>
</div>

<div class="tarjeta">
    <div class="tarjeta-flex">
        <div class="tarjeta-texto">
            <h3>Impulsan y protegen el ciclo del agua</h3>
            <p>
                Las copas de los árboles amortiguan el golpe directo de la lluvia y la hojarasca actúa como una esponja natural. Esto permite que el agua se infiltre lentamente hacia el subsuelo para recargar los mantos acuíferos, pozos y manantiales.
            </p>
            <p>
                Al mismo tiempo, frenan el escurrimiento superficial que provoca inundaciones en temporada de lluvias y devuelven humedad a la atmósfera mediante la evapotranspiración.
            </p>
        </div>
        <div class="espacio-imagen">
            <img src="{{ asset('img/ciclo-del-agua.jpe') }}" alt="Árboles purificando el aire">
        </div>
    </div>
</div>

<div class="tarjeta">
    <div class="tarjeta-flex">
        <div class="tarjeta-texto">
            <h3>Protegen el suelo contra la erosión</h3>
            <p>
                Cuando un terreno pierde su vegetación, el viento y las lluvias arrastran la capa fértil de tierra, volviendo el suelo árido e improductivo.
            </p>
            <p>
                Las raíces profundas de los árboles forman una red natural que sujeta la tierra con firmeza, previene deslaves en laderas y mantiene los nutrientes necesarios para que crezcan nuevas plantas.
            </p>
        </div>
        <div class="espacio-imagen">
            <img src="{{ asset('img/erocion.jpe') }}" alt="Árboles purificando el aire">
        </div>
    </div>
</div>

<div class="tarjeta">
    <div class="tarjeta-flex">
        <div class="tarjeta-texto">
            <h3>Conservan la biodiversidad local</h3>
            <p>
                Cada árbol funciona como un pequeño ecosistema que ofrece refugio, sombra y alimento para aves, ardillas, insectos polinizadores como abejas y mariposas, así como hongos y microorganismos benéficos.
            </p>
            <p>
                Plantar especies nativas ayuda a reconectar áreas verdes fragmentadas y evita que la fauna local desaparezca de nuestras comunidades.
            </p>
        </div>
        <div class="espacio-imagen">
            <img src="{{ asset('img/biodiversidad-local.jpe') }}" alt="Árboles purificando el aire">
        </div>
    </div>
</div>

<div class="tarjeta">
    <div class="tarjeta-flex">
        <div class="tarjeta-texto">
            <h3>Mejoran la salud y el entorno escolar</h3>
            <p>
                Contar con espacios arbolados cerca de escuelas y hogares disminuye la contaminación auditiva, mejora la concentración y reduce el estrés diario.
            </p>
            <p>
                Participar en jornadas de reforestación fomenta el trabajo en equipo y crea áreas frescas y agradables para convivir y aprender al aire libre.
            </p>
        </div>
        <div class="espacio-imagen">
            <img src="{{ asset('img/entorno.jpe') }}" alt="Árboles purificando el aire">
        </div>
    </div>
</div>
</div>
@endsection
</body>

</html>