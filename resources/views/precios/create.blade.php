@extends('layouts.app')

@section('title', 'Registrar precio')

@section('content')
    <div class="section-title">
        <h2>Registrar precio del café</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('precios.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ old('fecha', date('Y-m-d')) }}" required>
                @error('fecha') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Precio por kg</label>
                <input type="number" step="0.01" name="precio_por_kg" class="form-control" value="{{ old('precio_por_kg') }}" required>
                @error('precio_por_kg') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de café</label>
                <input type="text" name="tipo_cafe" class="form-control" placeholder="Cereza, pergamino..." value="{{ old('tipo_cafe') }}">
            </div>

            <button type="submit" class="btn btn-cafe">Guardar</button>
            <a href="{{ route('precios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection