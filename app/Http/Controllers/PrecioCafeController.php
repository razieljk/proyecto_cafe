<?php

namespace App\Http\Controllers;

use App\Models\PrecioCafe;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrecioCafeController extends Controller
{
    public function index()
    {
        $precios = PrecioCafe::latest('fecha')->paginate(15);
        return view('precios.index', compact('precios'));
    }

    public function create()
    {
        return view('precios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => [
                'required',
                'date',
                Rule::unique('precios_cafe')->where(function ($query) use ($request) {
                    return $query->where('tipo_cafe', $request->tipo_cafe);
                }),
            ],
            'precio_por_kg' => 'required|numeric|min:0',
            'tipo_cafe' => 'nullable|string|max:255',
        ], [
            'fecha.unique' => 'Ya existe un precio registrado para ese tipo de café en esta fecha.',
        ]);

        PrecioCafe::create($request->all());

        return redirect()->route('precios.index')->with('success', 'Precio registrado correctamente.');
    }

    public function edit(PrecioCafe $precio)
    {
        return view('precios.edit', compact('precio'));
    }

    public function update(Request $request, PrecioCafe $precio)
    {
        $request->validate([
            'fecha' => 'required|date|unique:precios_cafe,fecha,' . $precio->id,
            'precio_por_kg' => 'required|numeric|min:0',
            'tipo_cafe' => 'nullable|string|max:255',
        ]);

        $precio->update($request->all());

        return redirect()->route('precios.index')->with('success', 'Precio actualizado correctamente.');
    }

    public function destroy(PrecioCafe $precio)
    {
        $precio->delete();
        return redirect()->route('precios.index')->with('success', 'Precio eliminado correctamente.');
    }
}
