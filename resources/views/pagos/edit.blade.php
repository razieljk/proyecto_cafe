@extends('layouts.app')

@section('title', 'Editar pago')

@section('content')
    <div class="section-title">
        <h2>Editar pago</h2>
    </div>

    <div class="card-cafe p-4">
        <p><strong>Trabajador:</strong> {{ $pago->trabajador->nombre }}</p>
  
        <hr>

        <form action="{{ route('pagos.update', $pago) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Monto a pagar</label>
                <input type="number" step="0.01" name="monto" class="form-control" value="{{ old('monto', $pago->monto) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha de pago</label>
                <input type="date" name="fecha_pago" class="form-control" value="{{ old('fecha_pago', $pago->fecha_pago) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select" required>
                    <option value="pendiente" {{ old('estado', $pago->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="pagado" {{ old('estado', $pago->estado) == 'pagado' ? 'selected' : '' }}>Pagado</option>
                </select>
            </div>

            <button type="submit" class="btn btn-cafe">Actualizar</button>
            <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
@endsection