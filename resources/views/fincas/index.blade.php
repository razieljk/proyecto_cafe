@extends('layouts.app')

@section('title', 'Fincas')

@section('content')
<div class="d-flex justify-content-between align-items-center section-title">
    <h2>Fincas registradas</h2>
    <a href="{{ route('fincas.create') }}" class="btn btn-cafe">+ Nueva finca</a>
</div>

<div class="card-cafe p-3">
    <table class="table table-cafe">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Ubicación</th>
                <th>Área (ha)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($fincas as $finca)
            <tr>
                <td>{{ $finca->nombre }}</td>
                <td>{{ $finca->ubicacion }}</td>
                <td>{{ $finca->area_hectareas }}</td>
                <td>
                    <a href="{{ route('fincas.show', $finca) }}" class="badge badge-ver text-decoration-none p-2">Ver</a>
                    <a href="{{ route('fincas.edit', $finca) }}" class="badge badge-editar text-decoration-none p-2">Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-url="{{ route('fincas.destroy', $finca) }}">Eliminar</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $fincas->links() }}
@endsection