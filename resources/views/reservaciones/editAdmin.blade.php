<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar reservación admin</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

<h1>Editar reservación</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('reservaciones.updateAdmin', $reservacion->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nombre del cliente</label>
        <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" class="form-control" value="{{ auth()->user()->phone }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha del evento</label>
        <input type="date" name="fecha_evento" value="{{ $reservacion->fecha_evento }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Hora del evento</label>
        <input type="time" name="hora_evento" value="{{ $reservacion->hora_evento }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Lugar</label>
        <input type="text" name="lugar" value="{{ $reservacion->lugar }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Paquete</label>
        <select name="paquete_id" class="form-control">
            @foreach ($paquetes as $paquete)
                <option value="{{ $paquete->id }}" {{ $reservacion->paquete_id == $paquete->id ? 'selected' : '' }}>
                    {{ $paquete->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control">
            <option value="Pendiente" {{ $reservacion->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="Confirmada" {{ $reservacion->estado == 'Confirmada' ? 'selected' : '' }}>Confirmada</option>
            <option value="Cancelada" {{ $reservacion->estado == 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('reservaciones.admin') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
</body>
</html>