<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OBSERVATORIO PUCE')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">OBSERVATORIO PUCE</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('sectores.index') }}">Sectores</a>
                <a class="nav-link" href="{{ route('usuarios.index') }}">usuarios</a>
            </div>
            <!-- Buscador global -->
            <form method="GET" action="{{ route('buscar.global') }}" class="d-flex ms-auto">
                <input class="form-control me-2" type="search" name="q" placeholder="Buscar en todo el sistema..."
                    value="{{ request('q') }}">
                <button class="btn btn-outline-light" type="submit">Buscar</button>
            </form>
        </div>
    </nav>
    <main class="container">
        @yield('content')
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>