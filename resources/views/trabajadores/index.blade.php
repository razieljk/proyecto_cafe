@extends('layouts.app')

@section('title', 'Trabajadores')

@section('content')
<div class="d-flex justify-content-between align-items-center section-title">
    <h2>Trabajadores</h2>
    <a href="{{ route('trabajadores.create') }}" class="btn btn-cafe">+ Nuevo trabajador</a>
</div>

<form method="GET" action="{{ route('trabajadores.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o documento..." value="{{ $busqueda }}">
        <button type="submit" class="btn btn-cafe">Buscar</button>
        @if ($busqueda)
        <a href="{{ route('trabajadores.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        @endif
    </div>
</form>

<div class="card-cafe p-3">
    <table class="table table-cafe">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Tipo contrato</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($trabajadores as $trabajador)
            <tr>
                <td>{{ $trabajador->nombre }}</td>
                <td>{{ $trabajador->documento }}</td>
                <td>{{ $trabajador->telefono }}</td>
                <td>{{ ucfirst($trabajador->tipo_contrato) }}</td>
                <td>
                    <a href="{{ route('trabajadores.show', $trabajador) }}" class="badge badge-ver text-decoration-none p-2">Ver</a>
                    <a href="{{ route('trabajadores.edit', $trabajador) }}" class="badge badge-editar text-decoration-none p-2">Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-url="{{ route('trabajadores.destroy', $trabajador) }}">Eliminar</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">No se encontraron trabajadores.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $trabajadores->links() }}
@endsection