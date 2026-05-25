<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Favoritos - Star Wars Codex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0d1117; }
        .placeholder-planet { height: 250px; background-image: radial-gradient(circle at center, #161b22, #0d1117); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/">⭐ Star Wars Codex</a>
        <div class="collapse navbar-collapse justify-content-between">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="/personajes">Personajes</a></li>
                <li class="nav-item"><a class="nav-link" href="/planetas">Planetas</a></li>
                <li class="nav-item"><a class="nav-link active text-warning" href="/favoritos">Mis Favoritos</a></li>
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
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <h2 class="text-white border-bottom border-secondary pb-2 mb-4">Mi Colección Personal</h2>

    @if($notas->isEmpty())
        <div class="alert alert-secondary text-center py-5 bg-dark border-secondary mt-4">
            <span style="font-size: 3rem;">🚀</span>
            <h4 class="text-white mt-3">Tu colección está vacía</h4>
            <p class="text-secondary mb-0">Explora las pestañas de Personajes o Planetas y añade tus elementos favoritos.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach ($notas as $item)
                <div class="col-md-3">
                    <div class="card h-100 border-secondary bg-dark text-white position-relative">

                        <span class="badge {{ $item->tipo == 'personaje' ? 'bg-primary' : 'bg-info text-dark' }} position-absolute top-0 end-0 m-2 text-uppercase">
                            {{ $item->tipo }}
                        </span>

                        @if($item->imagen)
                            <img src="{{ $item->imagen }}" class="card-img-top" alt="{{ $item->nombre }}" style="height: 250px; object-fit: cover; object-position: top;">
                        @else
                            <div class="d-flex align-items-center justify-content-center placeholder-planet border-bottom border-secondary">
                                <span style="font-size: 3.5rem; opacity: 0.4;">🪐</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-warning mb-3">{{ $item->nombre }}</h5>

                            <div class="mt-auto">
                                <form action="/favoritos/{{ $item->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">🗑️ Eliminar</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>
