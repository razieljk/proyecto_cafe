@extends('layouts.app')

@section('title', 'Editar cosecha')

@section('content')
    <div class="section-title">
        <h2>Editar cosecha</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('cosechas.update', $cosecha) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Lote</label>
                <select name="lote_id" class="form-select" required>
                    @foreach ($lotes as $lote)
                        <option value="{{ $lote->id }}" {{ old('lote_id', $cosecha->lote_id) == $lote->id ? 'selected' : '' }}>
                            {{ $lote->nombre }} ({{ $lote->finca->nombre }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Trabajador</label>
                <select name="trabajador_id" class="form-select" required>
                    @foreach ($trabajadores as $trabajador)
                        <option value="{{ $trabajador->id }}" {{ old('trabajador_id', $cosecha->trabajador_id) == $trabajador->id ? 'selected' : '' }}>
                            {{ $trabajador->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ old('fecha', $cosecha->fecha) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kg recolectados</label>
                <input type="number" step="0.01" name="kg_recolectados" class="form-control" value="{{ old('kg_recolectados', $cosecha->kg_recolectados) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de café</label>
                <select name="tipo_cafe" class="form-select">
                    <option value="">Selecciona un tipo</option>
                    @foreach ($tiposCafe as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo_cafe', $cosecha->tipo_cafe) == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-cafe">Actualizar</button>
            <a href="{{ route('cosechas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection