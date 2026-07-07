<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema Café')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_cafe_bg.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-cafe">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo_cafe_bg.png') }}"
                 alt="Logo Sistema Café"
                 style="height:40px;">
            AgroPro
        </a>

        <div class="navbar-nav ms-auto d-flex flex-row align-items-center">
            <a class="nav-link" href="{{ route('fincas.index') }}">Fincas</a>
            <a class="nav-link" href="{{ route('lotes.index') }}">Lotes</a>
            <a class="nav-link" href="{{ route('precios.index') }}">Precios Café</a>
            <a class="nav-link" href="{{ route('trabajadores.index') }}">Trabajadores</a>
            <a class="nav-link" href="{{ route('cosechas.index') }}">Cosechas</a>
            <a class="nav-link" href="{{ route('pagos.index') }}">Pagos</a>

            <a href="#"
               class="nav-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Cerrar sesión
            </a>

            <form id="logout-form"
                  action="{{ route('logout') }}"
                  method="POST"
                  class="d-none">
                @csrf
            </form>
        </div>

    </div>
</nav>

    <div class="container mt-4">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('components.modal-eliminar')
</body>

</html>