<?php

namespace App\Http\Controllers;

use App\Models\Trabajador;
use Illuminate\Http\Request;

class TrabajadorController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('buscar');

        $trabajadores = Trabajador::when($busqueda, function ($query, $busqueda) {
            $query->where('nombre', 'like', "%{$busqueda}%")
                ->orWhere('documento', 'like', "%{$busqueda}%");
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trabajadores.index', compact('trabajadores', 'busqueda'));
    }

    public function create()
    {
        return view('trabajadores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'documento' => 'required|string|max:50|unique:trabajadores,documento',
            'telefono' => 'nullable|string|max:20',
            'tipo_contrato' => 'required|in:fijo,jornalero',
            'tarifa_por_kg' => 'nullable|numeric',
        ]);

        Trabajador::create($request->all());

        return redirect()->route('trabajadores.index')->with('success', 'Trabajador registrado correctamente.');
    }

    public function show(Trabajador $trabajador)
    {
        $trabajador->load('cosechas', 'pagos');
        return view('trabajadores.show', compact('trabajador'));
    }

    public function edit(Trabajador $trabajador)
    {
        return view('trabajadores.edit', compact('trabajador'));
    }

    public function update(Request $request, Trabajador $trabajador)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'documento' => 'required|string|max:50|unique:trabajadores,documento,' . $trabajador->id,
            'telefono' => 'nullable|string|max:20',
            'tipo_contrato' => 'required|in:fijo,jornalero',
            'tarifa_por_kg' => 'nullable|numeric',
        ]);

        $trabajador->update($request->all());

        return redirect()->route('trabajadores.index')->with('success', 'Trabajador actualizado correctamente.');
    }

    public function destroy(Trabajador $trabajador)
    {
        $trabajador->delete();
        return redirect()->route('trabajadores.index')->with('success', 'Trabajador eliminado correctamente.');
    }
}
