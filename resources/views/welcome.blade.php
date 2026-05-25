<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Star Wars Codex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Desplazamiento suave para el ancla del scroll */
        html { scroll-behavior: smooth; }

        body {
            background-color: #0d1117;
            font-family: system-ui, -apple-system, sans-serif;
        }

        /* Diseño del Hero Banner */
        .hero-banner {
            height: 90vh; /* Ocupa el 90% del alto de la pantalla */
            /* Usamos un gradiente oscuro que se funde con una imagen espacial de fondo */
            background-image: linear-gradient(rgba(13, 17, 23, 0.6), rgba(13, 17, 23, 1)), url('https://images.unsplash.com/photo-1462331940025-496dfbfc7564?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Animación para la flecha de scroll */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            color: #ffc107;
            text-decoration: none;
            font-size: 2rem;
            animation: bounce 2s infinite;
            transition: color 0.3s;
        }
        .scroll-indicator:hover { color: #fff; }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }

        .feature-icon { font-size: 3.5rem; margin-bottom: 1rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top border-bottom border-secondary" style="background-color: rgba(13, 17, 23, 0.95) !important;">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/">⭐ Star Wars Codex</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link active text-warning" href="/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="/personajes">Personajes</a></li>
                <li class="nav-item"><a class="nav-link" href="/planetas">Planetas</a></li>
                <li class="nav-item"><a class="nav-link" href="/favoritos">Mis Favoritos</a></li>
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item text-white mt-2 me-3">Hola, <span class="text-warning">{{ Auth::user()->name }}</span></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm mt-1">Salir</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm me-2 mt-1" href="{{ route('login') }}">Log in</a></li>
                    <li class="nav-item"><a class="btn btn-warning btn-sm fw-bold mt-1" href="{{ route('register') }}">Registro</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<header class="hero-banner text-center">
    <div class="container px-4">
        <h1 class="display-2 fw-bold text-white mb-4">El <span class="text-warning">Codex</span> Galáctico</h1>
        <p class="lead text-light mb-5 fs-4 mx-auto" style="max-width: 800px;">
            La base de datos definitiva de la galaxia. Explora expedientes completos de personajes, descubre nuevos mundos y clasifica tus archivos en un entorno seguro de nivel Imperial.
        </p>

        <div class="d-flex justify-content-center gap-3">
            <a href="/personajes" class="btn btn-warning btn-lg fw-bold px-4">Explorar Catálogo</a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">Crear Identidad</a>
            @endguest
        </div>
    </div>

    <a href="#informacion" class="scroll-indicator">
        ⬇
    </a>
</header>

<main id="informacion" class="container py-5 mt-5">

    <div class="row justify-content-center mb-5 text-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-white mb-3">Conocimiento de borde a borde</h2>
            <p class="text-secondary fs-5">
                El Star Wars Codex es una herramienta de consulta en tiempo real que sincroniza datos directamente desde las transmisiones de la API Akabab y SWAPI. Toda la información que necesitas sobre tus héroes, villanos y planetas, procesada en microsegundos y presentada en una interfaz moderna.
            </p>
        </div>
    </div>

    <div class="row g-5 text-center my-4">
        <div class="col-md-4">
            <div class="p-4 rounded border border-secondary h-100" style="background-color: #161b22;">
                <div class="feature-icon">👤</div>
                <h4 class="text-white fw-bold">Personajes HD</h4>
                <p class="text-secondary mt-3">Visualiza el catálogo completo de personajes con imágenes en alta calidad extraídas directamente de los archivos de la red.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded border border-secondary h-100" style="background-color: #161b22;">
                <div class="feature-icon">🪐</div>
                <h4 class="text-white fw-bold">Cartografía Estelar</h4>
                <p class="text-secondary mt-3">Investiga el clima, terreno y población de decenas de planetas conocidos gracias a nuestra paginación de datos remotos.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded border border-warning h-100 position-relative" style="background-color: #161b22;">
                    <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-warning text-dark">
                        Exclusivo
                    </span>
                <div class="feature-icon">⭐</div>
                <h4 class="text-white fw-bold">Base de Datos Privada</h4>
                <p class="text-secondary mt-3">Regístrate en el sistema y obtén tu propio panel de control para guardar tus personajes y planetas favoritos.</p>
            </div>
        </div>
    </div>

    <hr class="border-secondary my-5">

    <footer class="text-center text-secondary pb-4">
        <p>&copy; 2026 Star Wars Codex. Datos proporcionados por Akabab API y SWAPI.</p>
    </footer>

</main>

</body>
</html>
