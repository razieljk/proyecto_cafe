@extends('layouts.app')

@section('title', 'Precios del café')

@section('content')
<div class="d-flex justify-content-between align-items-center section-title">
    <h2>Historial de precios del café</h2>
    <a href="{{ route('precios.create') }}" class="btn btn-cafe">+ Registrar precio</a>
</div>

<div class="card-cafe p-3">
    <table class="table table-cafe">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Precio por kg</th>
                <th>Tipo café</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($precios as $precio)
            <tr>
                <td>{{ $precio->fecha }}</td>
                <td>${{ number_format($precio->precio_por_kg, 2) }}</td>
                <td>{{ $precio->tipo_cafe ?? '—' }}</td>
                <td>
                    <a href="{{ route('precios.edit', $precio) }}" class="badge badge-editar text-decoration-none p-2">Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-url="{{ route('precios.destroy', $precio) }}">Eliminar</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $precios->links() }}
@endsection