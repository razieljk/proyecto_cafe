@extends('layouts.auth')

@section('title', 'Verificar código — Agro Pro')

@section('content')

  <h3 class="card-title text-center mb-1">Ingresá el código</h3>
  <p class="text-center text-muted mb-4" style="font-size:14px;">
    Revisá tu correo o celular y escribí el código de 6 dígitos.
  </p>

  <div class="mb-3">
    <label class="form-label">Código de verificación</label>
    <input type="text"
           class="form-control text-center"
           id="codigo"
           maxlength="6"
           placeholder="000000"
           style="font-size:26px;letter-spacing:10px;">
    <div class="form-text text-center">El código expira en 10 minutos.</div>
  </div>

  <button class="btn w-100" onclick="verificarCodigo()">
    Verificar código
  </button>

  <span class="d-block text-center mt-3">
    <a href="{{ route('recuperar') }}" class="text-decoration-none">← Volver</a>
  </span>

@endsection

@push('scripts')
<script>
  const RUTA_VERIFICAR_POST = "{{ route('verificar.post') }}";
  const RUTA_NUEVA          = "{{ route('nueva_contrasena') }}";
  const CSRF_TOKEN          = "{{ csrf_token() }}";
</script>
<script src="{{ asset('js/verificar.js') }}"></script>
@endpush
