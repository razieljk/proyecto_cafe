@extends('layouts.app')

@section('title', 'Nueva finca')

@section('content')
    <div class="section-title">
        <h2>Registrar nueva finca</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('fincas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre de la finca</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ubicación</label>
                <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Área (hectáreas)</label>
                <input type="number" step="0.01" name="area_hectareas" class="form-control" value="{{ old('area_hectareas') }}">
            </div>

            <button type="submit" class="btn btn-cafe">Guardar</button>
            <a href="{{ route('fincas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection