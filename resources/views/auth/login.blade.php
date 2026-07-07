@extends('layouts.auth')

@section('title', 'Iniciar sesión — Agro Pro')

@section('content')

  <h3 class="card-title text-center mb-4">Iniciar sesión</h3>

  <form action="{{ route('login.post') }}" method="POST">
    @csrf

    {{-- Correo --}}
    <div class="mb-3">
      <label for="email" class="form-label">Correo electrónico</label>
      <input type="email"
             class="form-control @error('email') is-invalid @enderror"
             id="email"
             name="email"
             value="{{ old('email') }}"
             autocomplete="email"
             autofocus>
      @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    {{-- Contraseña --}}
    <div class="mb-3">
      <label for="password" class="form-label">Contraseña</label>
      <input type="password"
             class="form-control @error('password') is-invalid @enderror"
             id="password"
             name="password"
             autocomplete="current-password">
      @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    {{-- Recordarme --}}
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="remember" name="remember">
      <label class="form-check-label" for="remember">Recordarme</label>
    </div>

    <button type="submit" class="btn w-100">Entrar</button>

    <span class="d-block text-center mt-3">
      <a href="{{ route('recuperar') }}" class="text-decoration-none">
        ¿Olvidaste tu contraseña?
      </a>
    </span>

  </form>

@endsection
