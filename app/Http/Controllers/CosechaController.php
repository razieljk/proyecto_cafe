<?php

namespace App\Http\Controllers;

use App\Models\Cosecha;
use App\Models\Lote;
use App\Models\Trabajador;
use App\Models\PrecioCafe;
use Illuminate\Http\Request;

class CosechaController extends Controller
{
    public function index(Request $request)
    {
        $lote = $request->input('lote');
        $trabajador = $request->input('trabajador');

        $cosechas = Cosecha::with('lote', 'trabajador')
            ->when($lote, function ($query, $lote) {
                $query->whereHas('lote', function ($q) use ($lote) {
                    $q->where('nombre', 'like', "%{$lote}%");
                });
            })
            ->when($trabajador, function ($query, $trabajador) {
                $query->whereHas('trabajador', function ($q) use ($trabajador) {
                    $q->where('nombre', 'like', "%{$trabajador}%");
                });
            })
            ->latest('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('cosechas.index', compact('cosechas', 'lote', 'trabajador'));
    }

    public function create()
    {
        $lotes = Lote::all();
        $trabajadores = Trabajador::all();
        $tiposCafe = PrecioCafe::whereNotNull('tipo_cafe')->distinct()->pluck('tipo_cafe');

        return view('cosechas.create', compact('lotes', 'trabajadores', 'tiposCafe'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lote_id' => 'required|exists:lotes,id',
            'trabajador_id' => 'required|exists:trabajadores,id',
            'fecha' => 'required|date',
            'kg_recolectados' => 'required|numeric|min:0',
            'tipo_cafe' => 'nullable|string|max:255',
        ]);

        Cosecha::create($request->all());

        return redirect()->route('cosechas.index')->with('success', 'Cosecha registrada correctamente.');
    }

    public function show(Cosecha $cosecha)
    {
        $cosecha->load('lote', 'trabajador', 'pago', 'venta');
        return view('cosechas.show', compact('cosecha'));
    }

    public function edit(Cosecha $cosecha)
    {
        $lotes = Lote::all();
        $trabajadores = Trabajador::all();
        $tiposCafe = PrecioCafe::whereNotNull('tipo_cafe')->distinct()->pluck('tipo_cafe');

        return view('cosechas.edit', compact('cosecha', 'lotes', 'trabajadores', 'tiposCafe'));
    }

    public function update(Request $request, Cosecha $cosecha)
    {
        $request->validate([
            'lote_id' => 'required|exists:lotes,id',
            'trabajador_id' => 'required|exists:trabajadores,id',
            'fecha' => 'required|date',
            'kg_recolectados' => 'required|numeric|min:0',
            'tipo_cafe' => 'nullable|string|max:255',
        ]);

        $cosecha->update($request->all());

        return redirect()->route('cosechas.index')->with('success', 'Cosecha actualizada correctamente.');
    }

    public function destroy(Cosecha $cosecha)
    {
        $cosecha->delete();
        return redirect()->route('cosechas.index')->with('success', 'Cosecha eliminada correctamente.');
    }
}
