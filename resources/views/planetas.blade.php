<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planetas - Star Wars Codex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background-color: #0d1117; } </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/">⭐ Star Wars Codex</a>
        <div class="collapse navbar-collapse justify-content-between">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="/personajes">Personajes</a></li>
                <li class="nav-item"><a class="nav-link active text-warning" href="/planetas">Planetas</a></li>
                <li class="nav-item"><a class="nav-link" href="/favoritos">Mis Favoritos</a></li>
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item text-white mt-2 me-3">Hola, {{ Auth::user()->name }}</li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm mt-1">Salir</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Log in</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <h2 class="text-white border-bottom border-secondary pb-2 mb-4">Explorador de Planetas</h2>

    <div class="row g-4 mb-5">
        @foreach ($planetas as $planeta)
            <div class="col-md-4">
                <div class="card h-100 border-secondary bg-dark text-white">

                    <div class="d-flex align-items-center justify-content-center" style="height: 200px; background-image: radial-gradient(circle at center, #161b22, #0d1117); border-bottom: 1px solid #495057;">
                        <span style="font-size: 4rem; opacity: 0.5;">🪐</span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-warning">{{ $planeta['name'] }}</h5>

                        <ul class="list-unstyled text-secondary small mb-4 mt-2">
                            <li class="mb-1"><strong class="text-white">Clima:</strong> {{ ucfirst($planeta['climate']) }}</li>
                            <li class="mb-1"><strong class="text-white">Terreno:</strong> {{ ucfirst($planeta['terrain']) }}</li>
                            <li><strong class="text-white">Población:</strong> {{ $planeta['population'] }}</li>
                        </ul>

                        <div class="mt-auto">
                            @auth
                                <form action="/favoritos" method="POST">
                                    @csrf
                                    <input type="hidden" name="tipo" value="planeta">
                                    <input type="hidden" name="nombre" value="{{ $planeta['name'] }}">
                                    <input type="hidden" name="imagen" value="">
                                    <button type="submit" class="btn btn-sm btn-outline-warning w-100">➕ Añadir a Favoritos</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-sm btn-secondary w-100 disabled">Inicia sesión para guardar</a>
                            @endauth
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center" data-bs-theme="dark">
        {{ $planetas->links('pagination::bootstrap-5') }}
    </div>
</div>

</body>
</html>
