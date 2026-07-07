@extends('layouts.app')

@section('title', 'Detalle de lote')

@section('content')
    <div class="section-title">
        <h2>{{ $lote->nombre }}</h2>
    </div>

    <div class="card-cafe p-4 mb-4">
        <p><strong>Finca:</strong> {{ $lote->finca->nombre }}</p>
        <p><strong>Variedad:</strong> {{ $lote->variedad ?? 'No especificada' }}</p>
        <p><strong>Árboles:</strong> {{ $lote->num_arboles ?? '—' }}</p>
        <p><strong>Fecha de siembra:</strong> {{ $lote->fecha_siembra ?? '—' }}</p>
        <a href="{{ route('lotes.edit', $lote) }}" class="btn btn-cafe">Editar</a>
        <a href="{{ route('lotes.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    <h4 class="mb-3" style="color:#4A3424">Cosechas registradas</h4>
    <div class="card-cafe p-3 mb-4">
        @if ($lote->cosechas->isEmpty())
            <p class="text-muted mb-0">Aún no hay cosechas en este lote.</p>
        @else
            <table class="table table-cafe">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Trabajador</th>
                        <th>Kg recolectados</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lote->cosechas as $cosecha)
                        <tr>
                            <td>{{ $cosecha->fecha }}</td>
                            <td>{{ $cosecha->trabajador->nombre }}</td>
                            <td>{{ $cosecha->kg_recolectados }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection