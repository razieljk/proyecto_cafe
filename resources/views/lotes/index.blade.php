@extends('layouts.app')

@section('title', 'Lotes')

@section('content')
    <div class="d-flex justify-content-between align-items-center section-title">
        <h2>Lotes registrados</h2>
        <a href="{{ route('lotes.create') }}" class="btn btn-cafe">+ Nuevo lote</a>
    </div>

    <form method="GET" action="{{ route('lotes.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="nombre" class="form-control" placeholder="Buscar por nombre de lote..." value="{{ $nombre }}">
        </div>
        <div class="col-md-4">
            <input type="text" name="finca" class="form-control" placeholder="Buscar por finca..." value="{{ $finca }}">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-cafe">Filtrar</button>
            @if ($nombre || $finca)
                <a href="{{ route('lotes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="card-cafe p-3">
        <table class="table table-cafe">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Finca</th>
                    <th>Variedad</th>
                    <th>Árboles</th>
                    <th>Fecha siembra</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lotes as $lote)
                    <tr>
                        <td>{{ $lote->nombre }}</td>
                        <td>{{ $lote->finca->nombre }}</td>
                        <td>{{ $lote->variedad }}</td>
                        <td>{{ $lote->num_arboles }}</td>
                        <td>{{ $lote->fecha_siembra }}</td>
                        <td>
                            <a href="{{ route('lotes.show', $lote) }}" class="badge badge-ver text-decoration-none p-2">Ver</a>
                            <a href="{{ route('lotes.edit', $lote) }}" class="badge badge-editar text-decoration-none p-2">Editar</a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-url="{{ route('lotes.destroy', $lote) }}">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No se encontraron lotes.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $lotes->links() }}
@endsection