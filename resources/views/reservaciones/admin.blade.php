<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservaciones Admin</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

<form action="{{ route('admindashboard') }}" class="text-end">
    @csrf
    <button type="submit" class="btn btn-success">
        Regresar
    </button>
</form>

<h1>Administración de reservaciones</h1>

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
                <a href="{{ route('reservaciones.editAdmin', $reservacion->id) }}">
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