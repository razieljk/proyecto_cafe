@extends('layouts.app')

@section('title', 'Panel general')

@section('content')
<div class="section-title">
    <h2>Panel general</h2>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-cafe p-3">
            <div class="text-muted" style="font-size:13px">Fincas</div>
            <div style="font-size:24px;color:#4A3424;font-weight:bold">{{ $totalFincas }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-cafe p-3">
            <div class="text-muted" style="font-size:13px">Lotes</div>
            <div style="font-size:24px;color:#4A3424;font-weight:bold">{{ $totalLotes }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-cafe p-3">
            <div class="text-muted" style="font-size:13px">Trabajadores</div>
            <div style="font-size:24px;color:#4A3424;font-weight:bold">{{ $totalTrabajadores }}</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-3" style="background:#D9E8D4;border:1px solid #B8D4B0;border-radius:10px">
            <div style="font-size:13px;color:#2F5233">Kg totales recolectados</div>
            <div style="font-size:24px;color:#2F5233;font-weight:bold">{{ number_format($kgTotales, 1) }} kg</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3" style="background:#D9E8D4;border:1px solid #B8D4B0;border-radius:10px">
            <div style="font-size:13px;color:#2F5233">Kg este mes</div>
            <div style="font-size:24px;color:#2F5233;font-weight:bold">{{ number_format($kgEsteMes, 1) }} kg</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-3" style="background:#F3DFB8;border:1px solid #E3C68E;border-radius:10px;height:100%">
            @if ($preciosPorTipo->isEmpty())
            <div style="font-size:13px;color:#7A5A1E">Precio del café</div>
            <div style="font-size:16px;color:#7A5A1E">No hay precios registrados</div>
            @else
            <div id="carruselPrecios" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner">
                    @foreach ($preciosPorTipo as $index => $precio)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div style="text-align:center;padding:6px 0">
                            <div style="font-size:13px;color:#7A5A1E;text-transform:capitalize">{{ $precio->tipo_cafe }}</div>
                            <div style="font-size:24px;color:#7A5A1E;font-weight:bold;margin:4px 0">
                                ${{ number_format($precio->precio_por_kg, 2) }}/kg
                            </div>
                            <div style="font-size:11px;color:#9A7A3E">Actualizado: {{ $precio->fecha }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if ($preciosPorTipo->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#carruselPrecios" data-bs-slide="prev" style="width:15%">
                    <span class="carousel-control-prev-icon" style="filter:invert(0.5)"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carruselPrecios" data-bs-slide="next" style="width:15%">
                    <span class="carousel-control-next-icon" style="filter:invert(0.5)"></span>
                </button>
                @endif
            </div>
            @endif
        </div>
    </div>

    <div class="col-12">
        <div class="p-3" style="background:#F0D4D0;border:1px solid #E0B5AE;border-radius:10px">
            <div style="font-size:13px;color:#8A3B33">Pagos pendientes</div>
            <div style="font-size:24px;color:#8A3B33;font-weight:bold">${{ number_format($pagosPendientes, 2) }}</div>
        </div>
    </div>
</div>

<h4 class="mb-3" style="color:#4A3424">Últimas cosechas registradas</h4>
<div class="card-cafe p-3">
    @if ($ultimasCosechas->isEmpty())
    <p class="text-muted mb-0">Aún no hay cosechas registradas.</p>
    @else
    <table class="table table-cafe">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Lote</th>
                <th>Trabajador</th>
                <th>Kg</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ultimasCosechas as $cosecha)
            <tr>
                <td>{{ $cosecha->fecha }}</td>
                <td>{{ $cosecha->lote->nombre }}</td>
                <td>{{ $cosecha->trabajador->nombre }}</td>
                <td>{{ $cosecha->kg_recolectados }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection