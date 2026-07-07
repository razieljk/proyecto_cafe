@extends('layouts.app')

@section('title', 'Nuevo lote')

@section('content')
    <div class="section-title">
        <h2>Registrar nuevo lote</h2>
    </div>

    <div class="card-cafe p-4">
        <form action="{{ route('lotes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Finca</label>
                <select name="finca_id" class="form-select" required>
                    <option value="">Selecciona una finca</option>
                    @foreach ($fincas as $finca)
                        <option value="{{ $finca->id }}" {{ old('finca_id') == $finca->id ? 'selected' : '' }}>
                            {{ $finca->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('finca_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del lote</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Variedad</label>
                <input type="text" name="variedad" class="form-control" placeholder="Castillo, Caturra, Típica..." value="{{ old('variedad') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Número de árboles</label>
                <input type="number" name="num_arboles" class="form-control" value="{{ old('num_arboles') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha de siembra</label>
                <input type="date" name="fecha_siembra" class="form-control" value="{{ old('fecha_siembra') }}">
            </div>

            <button type="submit" class="btn btn-cafe">Guardar</button>
            <a href="{{ route('lotes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection