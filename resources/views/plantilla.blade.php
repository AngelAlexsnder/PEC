<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EcoSchool - @yield('titulo')</title>
    <!-- Tipos de letra diferentes desde Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f7f2;
            color: #333;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #2e7d32;
            color: white;
            text-align: center;
            padding: 20px;
        }
        h1, h2, h3 {
            font-family: 'Fredoka', sans-serif;
        }
        /* Estilo de las pestañas */
        nav {
            background-color: #1b5e20;
            text-align: center;
            padding: 10px 0;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            margin: 0 5px;
            border-radius: 15px;
            font-weight: bold;
        }
        nav a:hover, nav a.activo {
            background-color: #a5d6a7;
            color: #1b5e20;
        }
        /* Caja principal */
        .contenedor {
            max-width: 800px;
            margin: 25px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #c8e6c9;
        }
        .tarjeta {
            background-color: #f1f8e9;
            padding: 15px;
            margin: 12px 0;
            border-left: 5px solid #4caf50;
            border-radius: 6px;
        }
        footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

    <header>

        </svg>
        <h1>EcoSchool</h1>
        <p>Reforestación Sustentable en el Estado de México</p>
    </header>

    <!-- Menú de pestañas -->
    <nav>
        <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activo' : '' }}"> Reforestación</a>
        <a href="{{ route('escolar') }}" class="{{ request()->routeIs('escolar') ? 'activo' : '' }}"> En mi Escuela</a>
        <a href="{{ route('chalco') }}" class="{{ request()->routeIs('chalco') ? 'activo' : '' }}"> Árboles en Chalco</a>
    </nav>

    <div class="contenedor">
        @yield('contenido')
    </div>

    <footer>
        <p><em>"Cuidemos nuestros árboles, cuidemos nuestro hogar"</em></p>
        <p>Proyecto Escolar - Angel Alexander Saldivar Muñoz</p>
    </footer>

</body>
</html>