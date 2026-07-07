@extends('layouts.app')

@section('title', 'Nuevo trabajador')

@section('content')
    <div class="section-title">
        <h2>Registrar trabajador</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('trabajadores.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Documento</label>
                <input type="text" name="documento" class="form-control" value="{{ old('documento') }}" required>
                @error('documento') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de contrato</label>
                <select name="tipo_contrato" class="form-select" required>
                    <option value="jornalero" {{ old('tipo_contrato') == 'jornalero' ? 'selected' : '' }}>Jornalero</option>
                    <option value="fijo" {{ old('tipo_contrato') == 'fijo' ? 'selected' : '' }}>Fijo</option>
                </select>
            </div>

            <button type="submit" class="btn btn-cafe">Guardar</button>
            <a href="{{ route('trabajadores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection