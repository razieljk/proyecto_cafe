@extends('layouts.app')

@section('title', 'Detalle de trabajador')

@section('content')
<div class="section-title">
    <h2>{{ $trabajador->nombre }}</h2>
</div>

<div class="card-cafe p-4 mb-4">
    <p><strong>Documento:</strong> {{ $trabajador->documento }}</p>
    <p><strong>Teléfono:</strong> {{ $trabajador->telefono ?? '—' }}</p>
    <p><strong>Tipo de contrato:</strong> {{ ucfirst($trabajador->tipo_contrato) }}</p>
    <a href="{{ route('trabajadores.edit', $trabajador) }}" class="btn btn-cafe">Editar</a>
    <a href="{{ route('trabajadores.index') }}" class="btn btn-outline-secondary">Volver</a>
</div>

<h4 class="mb-3" style="color:#4A3424">Cosechas recolectadas</h4>
<div class="card-cafe p-3">
    @if ($trabajador->cosechas->isEmpty())
    <p class="text-muted mb-0">Este trabajador aún no tiene cosechas registradas.</p>
    @else
    <table class="table table-cafe">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Lote</th>
                <th>Kg recolectados</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($trabajador->cosechas as $cosecha)
            <tr>
                <td>{{ $cosecha->fecha }}</td>
                <td>{{ $cosecha->lote->nombre }}</td>
                <td>{{ $cosecha->kg_recolectados }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection