<?php

namespace App\Http\Controllers;

use App\Models\Finca;
use Illuminate\Http\Request;

class FincaController extends Controller
{
    public function index()
    {
        $fincas = Finca::latest()->paginate(10);
        return view('fincas.index', compact('fincas'));
    }

    public function create()
    {
        return view('fincas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'area_hectareas' => 'nullable|numeric',
        ]);

        Finca::create($request->all());

        return redirect()->route('fincas.index')->with('success', 'Finca creada correctamente.');
    }

    public function show(Finca $finca)
    {
        $finca->load('lotes');
        return view('fincas.show', compact('finca'));
    }

    public function edit(Finca $finca)
    {
        return view('fincas.edit', compact('finca'));
    }

    public function update(Request $request, Finca $finca)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'area_hectareas' => 'nullable|numeric',
        ]);

        $finca->update($request->all());

        return redirect()->route('fincas.index')->with('success', 'Finca actualizada correctamente.');
    }

    public function destroy(Finca $finca)
    {
        $finca->delete();
        return redirect()->route('fincas.index')->with('success', 'Finca eliminada correctamente.');
    }
}