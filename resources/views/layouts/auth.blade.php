<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Agro Pro — Café Control')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  {{-- CSS del proyecto (public/css/app.css) --}}
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">

  @stack('styles')
</head>
<body>

  {{-- ── Fondos rotativos ── --}}
  <div class="fondo-slider activo"
       style="background-image: url('{{ asset('images/cafetal_persona_fondo_1.jpg') }}')"></div>
  <div class="fondo-slider"
       style="background-image: url('{{ asset('images/cafe_listo_fondo_2.jpg') }}')"></div>
  <div class="fondo-slider"
       style="background-image: url('{{ asset('images/check_list_fondo_3.jpg') }}')"></div>

  {{-- ── Contenido de cada vista ── --}}
  <div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width:100%;max-width:420px;">
      <div class="card-body">

        {{-- Logo --}}
        <img src="{{ asset('images/Agro pro - cafe control.png') }}"
             alt="Logo Agro Pro"
             class="img-fluid mb-4"
             style="display:block;margin:auto;width:50%;border:4px solid #644734;border-radius:50%;">

        {{-- Mensajes flash --}}
        @if(session('success'))
          <div class="alert alert-success py-2 mb-3" style="font-size:14px;">
            {{ session('success') }}
          </div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger py-2 mb-3" style="font-size:14px;">
            {{ session('error') }}
          </div>
        @endif

        @yield('content')

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/fondos.js') }}"></script>
  @stack('scripts')
</body>
</html>
