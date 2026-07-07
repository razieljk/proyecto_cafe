@extends('layouts.app')

@section('title', 'Editar lote')

@section('content')
    <div class="section-title">
        <h2>Editar lote</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('lotes.update', $lote) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Finca</label>
                <select name="finca_id" class="form-select" required>
                    @foreach ($fincas as $finca)
                        <option value="{{ $finca->id }}" {{ old('finca_id', $lote->finca_id) == $finca->id ? 'selected' : '' }}>
                            {{ $finca->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del lote</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $lote->nombre) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Variedad</label>
                <input type="text" name="variedad" class="form-control" value="{{ old('variedad', $lote->variedad) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Número de árboles</label>
                <input type="number" name="num_arboles" class="form-control" value="{{ old('num_arboles', $lote->num_arboles) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha de siembra</label>
                <input type="date" name="fecha_siembra" class="form-control" value="{{ old('fecha_siembra', $lote->fecha_siembra) }}">
            </div>

            <button type="submit" class="btn btn-cafe">Actualizar</button>
            <a href="{{ route('lotes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection