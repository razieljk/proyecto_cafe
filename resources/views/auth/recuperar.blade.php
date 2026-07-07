@extends('layouts.auth')

@section('title', 'Recuperar contraseña — Agro Pro')

@section('content')

  <h3 class="card-title text-center mb-1">Recuperar contraseña</h3>
  <p class="text-center text-muted mb-4" style="font-size:14px;">
    Elegí cómo querés recibir el código de verificación
  </p>

  {{-- Campo correo --}}
  <div class="mb-3" id="campo-email">
    <label for="email" class="form-label">Correo electrónico</label>
    <input type="email" class="form-control" id="email" placeholder="ejemplo@correo.com">
    <div class="form-text">Te enviaremos un código de 6 dígitos.</div>
  </div>


  <button type="button" class="btn w-100" id="btn-enviar" onclick="enviarCodigo()">
    Enviar código
  </button>

  <span class="d-block text-center mt-3">
    <a href="{{ route('login') }}" class="text-decoration-none">← Volver al inicio de sesión</a>
  </span>

@endsection

@push('scripts')
<script>
  const RUTA_ENVIAR   = "{{ route('recuperar.enviar') }}";
  const RUTA_VERIFICAR = "{{ route('verificar') }}";
  const CSRF_TOKEN    = "{{ csrf_token() }}";
</script>
<script src="{{ asset('js/recuperar.js') }}"></script>
@endpush
