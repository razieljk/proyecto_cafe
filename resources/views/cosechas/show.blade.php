@extends('layouts.app')

@section('title', 'Detalle de cosecha')

@section('content')
    <div class="section-title">
        <h2>Cosecha del {{ $cosecha->fecha }}</h2>
    </div>

    <div class="card-cafe p-4 mb-4">
        <p><strong>Lote:</strong> {{ $cosecha->lote->nombre }}</p>
        <p><strong>Trabajador:</strong> {{ $cosecha->trabajador->nombre }}</p>
        <p><strong>Kg recolectados:</strong> {{ $cosecha->kg_recolectados }}</p>
        <p><strong>Tipo de café:</strong> {{ $cosecha->tipo_cafe ?? '—' }}</p>

        @if ($cosecha->pago)
            <p><strong>Pago asociado:</strong> ${{ number_format($cosecha->pago->monto, 2) }} ({{ $cosecha->pago->estado }})</p>
        @else
            <p class="text-muted">Aún no tiene pago registrado.</p>
        @endif

        <a href="{{ route('cosechas.edit', $cosecha) }}" class="btn btn-cafe">Editar</a>
        <a href="{{ route('cosechas.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
@endsection