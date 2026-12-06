<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoSchool — @yield('titulo')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bosque-oscuro: #133b1a;
            --bosque-principal: #1f6f34;
            --hoja-viva: #2e9e4c;
            --menta-suave: #e8f5ec;
            --menta-borde: #cfe8d6;
            --fondo-app: #f4f7f5;
            --superficie: #ffffff;
            --texto-principal: #1b261e;
            --texto-secundario: #526356;
            --sombra-suave: 0 8px 24px -10px rgba(19, 59, 26, 0.12);
            --sombra-hover: 0 14px 30px -10px rgba(19, 59, 26, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--fondo-app);
            color: var(--texto-principal);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Barra superior pegada arriba */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            height: 64px;
            width: 100%;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--menta-borde);
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .marca {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--bosque-oscuro);
            flex-shrink: 0;
        }

        .logo-badge {
            width: 34px;
            height: 24px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--bosque-principal), var(--hoja-viva));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(31, 111, 52, 0.25);
        }

        .marca-texto {
            font-family: 'Fredoka', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .marca-sub {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--texto-secundario);
            background: var(--menta-suave);
            padding: 2px 8px;
            border-radius: 999px;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            flex-wrap: nowrap;
        }

        nav a {
            color: var(--texto-secundario);
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.92rem;
            white-space: nowrap;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        nav a:hover {
            background-color: var(--menta-suave);
            color: var(--bosque-principal);
        }

        nav a.activo {
            background-color: var(--bosque-principal);
            color: #ffffff;
        }

        .sub-encabezado {
            max-width: 920px;
            width: calc(100% - 32px);
            margin: 20px auto 0;
        }

        .sub-encabezado p {
            margin: 0;
            color: var(--texto-secundario);
            font-size: 0.95rem;
            font-weight: 600;
        }

        h1, h2, h3 {
            font-family: 'Fredoka', sans-serif;
            color: var(--bosque-oscuro);
            margin-top: 0;
        }

        .contenedor {
            max-width: 920px;
            width: calc(100% - 32px);
            margin: 14px auto 28px;
            background: var(--superficie);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid var(--menta-borde);
            box-shadow: var(--sombra-suave);
        }

        .tarjeta {
            background: linear-gradient(180deg, #f8fcf9 0%, var(--menta-suave) 100%);
            padding: 18px 20px;
            margin: 14px 0;
            border-radius: 16px;
            border: 1px solid var(--menta-borde);
            border-left: 5px solid var(--hoja-viva);
            box-shadow: 0 4px 14px rgba(19, 59, 26, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .tarjeta:hover {
            transform: translateY(-2px);
            box-shadow: var(--sombra-hover);
        }

        footer {
            text-align: center;
            padding: 20px 16px 28px;
            font-size: 0.88rem;
            color: var(--texto-secundario);
            border-top: 1px solid rgba(207, 232, 214, 0.7);
            background: rgba(255, 255, 255, 0.6);
        }

        footer p {
            margin: 4px 0;
        }

        @media (max-width: 720px) {
            .topbar {
                height: auto;
                padding: 10px 14px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .marca {
                justify-content: flex-start;
                gap: 8px;
            }

            .marca-texto {
                font-size: 1.15rem;
            }

            nav {
                justify-content: flex-start;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                padding-bottom: 2px;
                gap: 6px;
            }

            nav::-webkit-scrollbar {
                display: none;
            }

            nav a {
                padding: 6px 13px;
                font-size: 0.86rem;
            }

            .sub-encabezado {
                margin-top: 14px;
            }

            .sub-encabezado p {
                font-size: 0.86rem;
            }

            .contenedor {
                padding: 20px;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

    <header class="topbar">
        <a href="{{ route('inicio') }}" class="marca">
            <span class="logo-badge" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                </svg>
            </span>
            <span class="marca-texto">EcoSchool</span>
            <span class="marca-sub">Edomex</span>
        </a>

        <nav aria-label="Navegación principal">
            <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activo' : '' }}">Reforestación</a>
            <a href="{{ route('escolar') }}" class="{{ request()->routeIs('escolar') ? 'activo' : '' }}">En el CBTa No. 35</a>
            <a href="{{ route('pais') }}" class="{{ request()->routeIs('pais') ? 'activo' : '' }}">En el país</a>
        </nav>
    </header>
    <main class="contenedor">
        @yield('contenido')
    </main>

    <footer>
        <p><em>"Cuidemos los árboles, cuidemos su hogar"</em></p>
        <p>Proyecto Escolar — Angel Alexander Saldivar Muñoz <br>
            Profesor — Mariano Sanchez Reyes
        </p>
    </footer>

</body>
</html>