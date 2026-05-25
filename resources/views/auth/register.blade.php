<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Star Wars Codex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            background-image: radial-gradient(circle at center, #161b22 0%, #0d1117 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        .auth-card {
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 2.5rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/">⭐ Star Wars Codex</a>
        <div class="collapse navbar-collapse justify-content-between">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="/personajes">Personajes</a></li>
                <li class="nav-item"><a class="nav-link" href="/planetas">Planetas</a></li>
                <li class="nav-item"><a class="nav-link" href="/favoritos">Mis Favoritos</a></li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Log in</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="auth-container">
    <div class="auth-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-white">Nueva Identidad</h3>
            <p class="text-secondary small mt-2">Date de alta en la red del Codex</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 text-center small">Error en los datos proporcionados.</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label text-secondary small">Nombre de Usuario (Alias)</label>
                <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small">Frecuencia (Correo electrónico)</label>
                <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary small">Código (Contraseña)</label>
                    <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label text-secondary small">Confirmar Código</label>
                    <input type="password" name="password_confirmation" class="form-control bg-dark text-white border-secondary" required>
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold">Registrar Credenciales</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-secondary text-decoration-none small">¿Ya tienes una cuenta? Inicia sesión</a>
        </div>
    </div>
</div>

</body>
</html>
