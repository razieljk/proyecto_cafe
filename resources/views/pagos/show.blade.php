@extends('layouts.app')

@section('title', 'Detalle de pago')

@section('content')
    <div class="section-title">
        <h2>Pago a {{ $pago->trabajador->nombre }}</h2>
    </div>

    <div class="card-cafe p-4 mb-4">
        <p><strong>Monto total:</strong> ${{ number_format($pago->monto, 2) }}</p>
        <p><strong>Fecha de pago:</strong> {{ $pago->fecha_pago ?? 'No registrada' }}</p>
        <p><strong>Estado:</strong>
            @if ($pago->estado === 'pagado')
                <span class="badge badge-ver">Pagado</span>
            @else
                <span class="badge badge-editar">Pendiente</span>
            @endif
        </p>
        <a href="{{ route('pagos.edit', $pago) }}" class="btn btn-cafe">Editar</a>
        <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    <h4 class="mb-3" style="color:#4A3424">Cosechas incluidas en este pago</h4>
    <div class="card-cafe p-3">
        <table class="table table-cafe">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Lote</th>
                    <th>Kg recolectados</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pago->cosechas as $cosecha)
                    <tr>
                        <td>{{ $cosecha->fecha }}</td>
                        <td>{{ $cosecha->lote->nombre }}</td>
                        <td>{{ $cosecha->kg_recolectados }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection