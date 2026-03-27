<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paquete;

class PaqueteController extends Controller
{
    public function index()
    {
        $paquetes = Paquete::all();
        return view('Paquetes.index', compact('paquetes'));
    }

    public function create()
    {
        return view('Paquetes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
        ]);

        Paquete::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
        ]);

        return redirect()->route('paquetes.index')
            ->with('crear', 'Paquete creado correctamente');
    }

    public function edit(Paquete $paquete)
    {
        return view('Paquetes.edit', compact('paquete'));
    }

    public function update(Request $request, Paquete $paquete)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
        ]);

        $paquete->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
        ]);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete actualizado correctamente');
    }

    public function destroy(Paquete $paquete)
    {
        $paquete->delete();

        return redirect()->route('paquetes.index')
            ->with('success', 'Registro eliminado');
    }
}