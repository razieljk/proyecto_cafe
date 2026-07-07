@extends('layouts.app')

@section('title', 'Nueva cosecha')

@section('content')
    <div class="section-title">
        <h2>Registrar cosecha</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('cosechas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Lote</label>
                <select name="lote_id" class="form-select" required>
                    <option value="">Selecciona un lote</option>
                    @foreach ($lotes as $lote)
                        <option value="{{ $lote->id }}" {{ old('lote_id') == $lote->id ? 'selected' : '' }}>
                            {{ $lote->nombre }} ({{ $lote->finca->nombre }})
                        </option>
                    @endforeach
                </select>
                @error('lote_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Trabajador</label>
                <select name="trabajador_id" class="form-select" required>
                    <option value="">Selecciona un trabajador</option>
                    @foreach ($trabajadores as $trabajador)
                        <option value="{{ $trabajador->id }}" {{ old('trabajador_id') == $trabajador->id ? 'selected' : '' }}>
                            {{ $trabajador->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('trabajador_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ old('fecha', date('Y-m-d')) }}" required>
                @error('fecha') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kg recolectados</label>
                <input type="number" step="0.01" name="kg_recolectados" class="form-control" value="{{ old('kg_recolectados') }}" required>
                @error('kg_recolectados') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de café</label>
                <select name="tipo_cafe" class="form-select">
                    <option value="">Selecciona un tipo</option>
                    @foreach ($tiposCafe as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo_cafe') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                    @endforeach
                </select>
                @if ($tiposCafe->isEmpty())
                    <small class="text-muted">Aún no hay tipos registrados. <a href="{{ route('precios.create') }}">Registra un precio</a> primero.</small>
                @endif
            </div>

            <button type="submit" class="btn btn-cafe">Guardar</button>
            <a href="{{ route('cosechas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection