<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Finca;
use Illuminate\Http\Request;

class LoteController extends Controller
{
    public function index(Request $request)
    {
        $nombre = $request->input('nombre');
        $finca = $request->input('finca');

        $lotes = Lote::with('finca')
            ->when($nombre, function ($query, $nombre) {
                $query->where('nombre', 'like', "%{$nombre}%");
            })
            ->when($finca, function ($query, $finca) {
                $query->whereHas('finca', function ($q) use ($finca) {
                    $q->where('nombre', 'like', "%{$finca}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lotes.index', compact('lotes', 'nombre', 'finca'));
    }

    public function create()
    {
        $fincas = Finca::all();
        return view('lotes.create', compact('fincas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'finca_id' => 'required|exists:fincas,id',
            'nombre' => 'required|string|max:255',
            'variedad' => 'nullable|string|max:255',
            'num_arboles' => 'nullable|integer',
            'fecha_siembra' => 'nullable|date',
        ]);

        Lote::create($request->all());

        return redirect()->route('lotes.index')->with('success', 'Lote creado correctamente.');
    }

    public function show(Lote $lote)
    {
        $lote->load('finca', 'cosechas', 'aplicaciones');
        return view('lotes.show', compact('lote'));
    }

    public function edit(Lote $lote)
    {
        $fincas = Finca::all();
        return view('lotes.edit', compact('lote', 'fincas'));
    }

    public function update(Request $request, Lote $lote)
    {
        $request->validate([
            'finca_id' => 'required|exists:fincas,id',
            'nombre' => 'required|string|max:255',
            'variedad' => 'nullable|string|max:255',
            'num_arboles' => 'nullable|integer',
            'fecha_siembra' => 'nullable|date',
        ]);

        $lote->update($request->all());

        return redirect()->route('lotes.index')->with('success', 'Lote actualizado correctamente.');
    }

    public function destroy(Lote $lote)
    {
        $lote->delete();
        return redirect()->route('lotes.index')->with('success', 'Lote eliminado correctamente.');
    }
}
