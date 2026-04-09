<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear reservación</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

<h1>Registrar reservación</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('reservaciones.store') }}" method="POST">
    @csrf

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
        <input type="date" name="fecha_evento" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Hora del evento</label>
        <input type="time" name="hora_evento" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Lugar</label>
        <input type="text" name="lugar" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Paquete</label>
        <select name="paquete_id" class="form-control">
            @foreach ($paquetes as $paquete)
                <option value="{{ $paquete->id }}">{{ $paquete->nombre }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('reservaciones.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
</body>
</html>