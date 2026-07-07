@extends('layouts.app')

@section('title', 'Editar precio')

@section('content')
    <div class="section-title">
        <h2>Editar precio del café</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('precios.update', $precio) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ old('fecha', $precio->fecha) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio por kg</label>
                <input type="number" step="0.01" name="precio_por_kg" class="form-control" value="{{ old('precio_por_kg', $precio->precio_por_kg) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de café</label>
                <input type="text" name="tipo_cafe" class="form-control" value="{{ old('tipo_cafe', $precio->tipo_cafe) }}">
            </div>

            <button type="submit" class="btn btn-cafe">Actualizar</button>
            <a href="{{ route('precios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection