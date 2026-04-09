<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservaciones</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

<form action="{{ route('cerrar') }}" method="POST" class="text-end">
    @csrf
    <button type="submit" class="btn btn-danger">
        Cerrar sesión
    </button>
</form>

<h1>Reservaciones</h1>

<div class="d-flex justify-content-end mb-2">
    <a href="{{ route('reservaciones.create') }}">
        <button class="btn btn-success mb-3">
            Nueva reservación
        </button>
    </a>
</div>

@include('partials.alerts')

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Teléfono</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Lugar</th>
            <th>Paquete</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($reservaciones as $reservacion)
        <tr>
            <td>{{ $reservacion->id }}</td>
            <td>{{ $reservacion->nombre_cliente }}</td>
            <td>{{ $reservacion->telefono }}</td>
            <td>{{ $reservacion->fecha_evento }}</td>
            <td>{{ $reservacion->hora_evento }}</td>
            <td>{{ $reservacion->lugar }}</td>
            <td>{{ $reservacion->paquete->nombre }}</td>
            <td>{{ $reservacion->estado }}</td>
            <td>
                <a href="{{ route('reservaciones.edit', $reservacion->id) }}">
                    <button class="btn btn-warning">Editar</button>
                </a>

                <form action="{{ route('reservaciones.destroy', $reservacion->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
</body>
</html>