@extends('layouts.app')

@section('title', 'Cosechas')

@section('content')
<div class="d-flex justify-content-between align-items-center section-title">
    <h2>Registro de cosechas</h2>
    <a href="{{ route('cosechas.create') }}" class="btn btn-cafe">+ Nueva cosecha</a>
</div>

<form method="GET" action="{{ route('cosechas.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="lote" class="form-control" placeholder="Buscar por lote..." value="{{ $lote }}">
    </div>
    <div class="col-md-4">
        <input type="text" name="trabajador" class="form-control" placeholder="Buscar por trabajador..." value="{{ $trabajador }}">
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-cafe">Filtrar</button>
        @if ($lote || $trabajador)
        <a href="{{ route('cosechas.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        @endif
    </div>
</form>

<div class="card-cafe p-3">
    <table class="table table-cafe">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Lote</th>
                <th>Trabajador</th>
                <th>Kg recolectados</th>
                <th>Tipo café</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cosechas as $cosecha)
            <tr>
                <td>{{ $cosecha->fecha }}</td>
                <td>{{ $cosecha->lote->nombre }}</td>
                <td>{{ $cosecha->trabajador->nombre }}</td>
                <td>{{ $cosecha->kg_recolectados }}</td>
                <td>{{ $cosecha->tipo_cafe ?? '—' }}</td>
                <td>
                    <a href="{{ route('cosechas.show', $cosecha) }}" class="badge badge-ver text-decoration-none p-2">Ver</a>
                    <a href="{{ route('cosechas.edit', $cosecha) }}" class="badge badge-editar text-decoration-none p-2">Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-url="{{ route('cosechas.destroy', $cosecha) }}">Eliminar</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No se encontraron cosechas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $cosechas->links() }}
@endsection