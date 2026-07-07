@extends('layouts.auth')

@section('title', 'Nueva contraseña — Agro Pro')

@section('content')

  <h3 class="card-title text-center mb-1">Nueva contraseña</h3>
  <p class="text-center text-muted mb-4" style="font-size:14px;">
    Ingresá tu nueva contraseña. Debe tener al menos 8 caracteres.
  </p>

  <form action="{{ route('nueva_contrasena.post') }}" method="POST">
    @csrf

    {{-- Nueva contraseña --}}
    <div class="mb-3">
      <label for="contrasena" class="form-label">Nueva contraseña</label>
      <input type="password"
             class="form-control @error('contrasena') is-invalid @enderror"
             id="contrasena"
             name="contrasena"
             minlength="8">
      @error('contrasena')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    {{-- Confirmar contraseña --}}
    <div class="mb-3">
      <label for="contrasena_confirmation" class="form-label">Confirmar contraseña</label>
      <input type="password"
             class="form-control @error('contrasena_confirmation') is-invalid @enderror"
             id="contrasena_confirmation"
             name="contrasena_confirmation"
             minlength="8">
      @error('contrasena_confirmation')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <button type="submit" class="btn w-100">Guardar nueva contraseña</button>

  </form>

@endsection
