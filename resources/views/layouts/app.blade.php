<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PixelStock</title>

    {{-- Bootstrap per CDN: no cal npm ni Vite. Substitueix la línia @vite(...) del laravel/ui --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">PixelStock</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            {{-- MENÚ DE L'ERP: afegeix-hi un enllaç per cada mòdul que facis --}}
            {{-- Route::has evita que peti si la ruta encara no existeix --}}
            <ul class="navbar-nav me-auto">
                @if (Route::has('producte.index'))
                    <li class="nav-item"><a class="nav-link" href="{{ route('producte.index') }}">Productes</a></li>
                @endif
                @if (Route::has('empleats.index'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('empleats.index') }}">Empleats</a></li>
                    @endif
            </ul>

            {{-- LOGIN / USUARI (igual que el layout de laravel/ui) --}}
            <ul class="navbar-nav ms-auto">
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Entrar</a></li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrar-se</a></li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Sortir
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    @include('parcials.missatges')
    @yield('content')
</main>
</body>
</html>
