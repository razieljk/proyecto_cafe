@extends('layouts.app')

@section('title', 'Detalle de finca')

@section('content')
    <div class="section-title">
        <h2>{{ $finca->nombre }}</h2>
    </div>

    <div class="card-cafe p-4 mb-4">
        <p><strong>Ubicación:</strong> {{ $finca->ubicacion ?? 'No especificada' }}</p>
        <p><strong>Área:</strong> {{ $finca->area_hectareas ?? '—' }} hectáreas</p>
        <a href="{{ route('fincas.edit', $finca) }}" class="btn btn-cafe">Editar</a>
        <a href="{{ route('fincas.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    <h4 class="mb-3" style="color:#4A3424">Lotes de esta finca</h4>
    <div class="card-cafe p-3">
        @if ($finca->lotes->isEmpty())
            <p class="text-muted mb-0">Esta finca aún no tiene lotes registrados.</p>
        @else
            <table class="table table-cafe">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Variedad</th>
                        <th>Árboles</th>
                        <th>Fecha siembra</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($finca->lotes as $lote)
                        <tr>
                            <td>{{ $lote->nombre }}</td>
                            <td>{{ $lote->variedad }}</td>
                            <td>{{ $lote->num_arboles }}</td>
                            <td>{{ $lote->fecha_siembra }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection