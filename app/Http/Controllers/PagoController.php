<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Cosecha;
use App\Models\Trabajador;
use App\Models\PrecioCafe;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $trabajador = $request->input('trabajador');
        $estado = $request->input('estado');

        $pagos = Pago::with('trabajador', 'cosechas')
            ->when($trabajador, function ($query, $trabajador) {
                $query->whereHas('trabajador', function ($q) use ($trabajador) {
                    $q->where('nombre', 'like', "%{$trabajador}%");
                });
            })
            ->when($estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pagos.index', compact('pagos', 'trabajador', 'estado'));
    }

    public function create()
    {
        // Trabajadores que tienen al menos una cosecha sin pago asociado
        $trabajadores = Trabajador::whereHas('cosechas', function ($query) {
            $query->whereDoesntHave('pagos');
        })->with('cosechas.pagos')->get();

        $resumen = [];

        foreach ($trabajadores as $trabajador) {
            $pendientes = $trabajador->cosechas->filter(function ($cosecha) {
                return $cosecha->pagos->isEmpty();
            });

            $totalKg = $pendientes->sum('kg_recolectados');
            $totalMonto = 0;

            foreach ($pendientes as $cosecha) {
                $totalMonto += $cosecha->kg_recolectados * $this->precioVigente($cosecha->fecha, $cosecha->tipo_cafe);
            }

            $resumen[$trabajador->id] = [
                'cosechas' => $pendientes->count(),
                'kg' => $totalKg,
                'monto' => $totalMonto,
            ];
        }

        return view('pagos.create', compact('trabajadores', 'resumen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'trabajador_id' => 'required|exists:trabajadores,id',
            'fecha_pago' => 'nullable|date',
            'estado' => 'required|in:pendiente,pagado',
        ]);

        $cosechasPendientes = Cosecha::where('trabajador_id', $request->trabajador_id)
            ->whereDoesntHave('pagos')
            ->get();

        if ($cosechasPendientes->isEmpty()) {
            return back()->with('error', 'Este trabajador no tiene cosechas pendientes de pago.');
        }

        $montoTotal = 0;
        foreach ($cosechasPendientes as $cosecha) {
            $montoTotal += $cosecha->kg_recolectados * $this->precioVigente($cosecha->fecha, $cosecha->tipo_cafe);
        }

        // Crear UN solo pago agrupado
        $pago = Pago::create([
            'trabajador_id' => $request->trabajador_id,
            'monto' => $montoTotal,
            'fecha_pago' => $request->fecha_pago,
            'estado' => $request->estado,
        ]);

        // Vincular todas las cosechas pendientes a este pago
        $pago->cosechas()->attach($cosechasPendientes->pluck('id'));

        return redirect()->route('pagos.index')->with('success', 'Pago registrado correctamente, agrupando ' . $cosechasPendientes->count() . ' cosecha(s).');
    }

    public function show(Pago $pago)
    {
        $pago->load('trabajador', 'cosechas.lote');
        return view('pagos.show', compact('pago'));
    }

    public function edit(Pago $pago)
    {
        return view('pagos.edit', compact('pago'));
    }

    public function update(Request $request, Pago $pago)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'nullable|date',
            'estado' => 'required|in:pendiente,pagado',
        ]);

        $pago->update($request->only('monto', 'fecha_pago', 'estado'));

        return redirect()->route('pagos.index')->with('success', 'Pago actualizado correctamente.');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return redirect()->route('pagos.index')->with('success', 'Pago eliminado correctamente.');
    }

    private function precioVigente($fecha, $tipoCafe = 'cereza')
    {
        $precio = PrecioCafe::where('fecha', '<=', $fecha)
            ->where('tipo_cafe', $tipoCafe)
            ->orderBy('fecha', 'desc')
            ->first();

        return $precio ? $precio->precio_por_kg : 0;
    }
}