@extends('layouts.app')

@section('title', 'Pagos')

@section('content')
<div class="d-flex justify-content-between align-items-center section-title">
    <h2>Pagos a trabajadores</h2>
    <a href="{{ route('pagos.create') }}" class="btn btn-cafe">+ Nuevo pago</a>
</div>

<form method="GET" action="{{ route('pagos.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="trabajador" class="form-control" placeholder="Buscar por trabajador..." value="{{ $trabajador }}">
    </div>
    <div class="col-md-4">
        <select name="estado" class="form-select">
            <option value="">Todos los estados</option>
            <option value="pendiente" {{ $estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="pagado" {{ $estado == 'pagado' ? 'selected' : '' }}>Pagado</option>
        </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-cafe">Filtrar</button>
        @if ($trabajador || $estado)
        <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        @endif
    </div>
</form>

<div class="card-cafe p-3">
    <table class="table table-cafe">
        <thead>
            <tr>
                <th>Trabajador</th>
                <th>Pago Total</th>
                <th>Dias de cosecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pagos as $pago)
            <tr>
                <td>{{ $pago->trabajador->nombre }}</td> 
                <td>${{ number_format($pago->monto, 2) }}</td>
                <td>{{ $pago->cosechas->count() }} cosecha(s)</td>
                <td>
                    @if ($pago->estado === 'pagado')
                    <span class="badge badge-ver">Pagado</span>
                    @else
                    <span class="badge badge-editar">Pendiente</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('pagos.show', $pago) }}" class="badge badge-ver text-decoration-none p-2">Ver</a>
                    <a href="{{ route('pagos.edit', $pago) }}" class="badge badge-editar text-decoration-none p-2">Editar</a>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-url="{{ route('pagos.destroy', $pago) }}">Eliminar</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No se encontraron pagos.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $pagos->links() }}
@endsection