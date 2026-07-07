<?php

namespace App\Http\Controllers;

use App\Models\Finca;
use App\Models\Lote;
use App\Models\Trabajador;
use App\Models\Cosecha;
use App\Models\Pago;
use App\Models\PrecioCafe;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFincas = Finca::count();
        $totalLotes = Lote::count();
        $totalTrabajadores = Trabajador::count();

        $kgTotales = Cosecha::sum('kg_recolectados');

        $kgEsteMes = Cosecha::whereMonth('fecha', now()->month)
            ->whereYear('fecha', now()->year)
            ->sum('kg_recolectados');

        $pagosPendientes = Pago::where('estado', 'pendiente')->sum('monto');

        // Último precio registrado para cada tipo de café
        $preciosPorTipo = PrecioCafe::whereNotNull('tipo_cafe')
            ->orderBy('fecha', 'desc')
            ->get()
            ->unique('tipo_cafe')
            ->values();

        $ultimasCosechas = Cosecha::with('lote', 'trabajador')
            ->latest('fecha')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalFincas',
            'totalLotes',
            'totalTrabajadores',
            'kgTotales',
            'kgEsteMes',
            'pagosPendientes',
            'preciosPorTipo',
            'ultimasCosechas'
        ));
    }
}