<?php

namespace App\Http\Controllers;

use App\Models\Reservacion;
use App\Models\Paquete;
use Illuminate\Http\Request;

class ReservacionController extends Controller
{
    public function index()
    {   
       $reservaciones = Reservacion::where('user_id', auth()->id())->get();
        return view('reservaciones.index', compact('reservaciones'));
    }

    public function create()
    {
        $paquetes = Paquete::all();
        return view('reservaciones.create', compact('paquetes'));
    }

   public function store(Request $request)
    {
    $request->validate([
        'fecha_evento' => 'required|date',
        'hora_evento' => 'required',
        'lugar' => 'required|string|max:255',
        'paquete_id' => 'required|exists:paquetes,id',
    ]);

    Reservacion::create([
        'user_id' => auth()->id(),
        'nombre_cliente' => auth()->user()->name,
        'telefono' => auth()->user()->phone,
        'fecha_evento' => $request->fecha_evento,
        'hora_evento' => $request->hora_evento,
        'lugar' => $request->lugar,
        'paquete_id' => $request->paquete_id,
        'estado' => 'Pendiente',
    ]);

    return redirect()->route('reservaciones.index')
        ->with('success', 'Reservación creada correctamente');
    }

    public function edit(Reservacion $reservacion)
    {
        $paquetes = Paquete::all();
        return view('reservaciones.edit', compact('reservacion', 'paquetes'));
    }

    public function update(Request $request, Reservacion $reservacion)
    {
        $request->validate([
            'fecha_evento' => 'required|date',
            'hora_evento' => 'required',
            'lugar' => 'required|string|max:255',
            'paquete_id' => 'required|exists:paquetes,id',
        ]);

        $reservacion->update([
            'fecha_evento' => $request->fecha_evento,
            'hora_evento' => $request->hora_evento,
            'lugar' => $request->lugar,
            'paquete_id' => $request->paquete_id,
  
        ]);

        return redirect()->route('reservaciones.index')
            ->with('success', 'Reservación actualizada correctamente');
    }

    public function destroy(Reservacion $reservacion)
    {
        $reservacion->delete();

        return redirect()->route('reservaciones.index')
            ->with('success', 'Reservación eliminada correctamente');
    }
    
    public function adminIndex()
    {
    $reservaciones = Reservacion::all();
    return view('reservaciones.admin', compact('reservaciones'));
    }

    public function editAdmin(Reservacion $reservacion)
    {
    $paquetes = Paquete::all();
    return view('reservaciones.editAdmin', compact('reservacion', 'paquetes'));
    }

    public function updateAdmin(Request $request, Reservacion $reservacion)
    {
    $request->validate([
        'fecha_evento' => 'required|date',
        'hora_evento' => 'required',
        'lugar' => 'required|string|max:255',
        'paquete_id' => 'required|exists:paquetes,id',
        'estado' => 'required|string|max:50',
    ]);

    $reservacion->update([
        'fecha_evento' => $request->fecha_evento,
        'hora_evento' => $request->hora_evento,
        'lugar' => $request->lugar,
        'paquete_id' => $request->paquete_id,
        'estado' => $request->estado,
    ]);

    return redirect()->route('reservaciones.admin')
        ->with('success', 'Reservación actualizada correctamente');
    }
}