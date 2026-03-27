<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paquetes fotográficos</title>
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
<h1>Paquetes fotográficos</h1>

<div class="d-flex justify-content-end mb-2">
    <a href="{{ route('paquetes.create') }}">
        <button class="btn btn-success mb-3">
            Nuevo paquete
        </button>
    </a>
</div>
@include('partials.alerts')
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($paquetes as $Paquete)
        <tr>
            <td>{{ $Paquete->id }}</td>
            <td>{{ $Paquete->nombre }}</td>
            <td>{{ $Paquete->descripcion }}</td>
            <td>{{ $Paquete->precio }}</td>
            <td>
                <a href="{{ route('paquetes.edit', $Paquete->id) }}">
                    <button class="btn btn-warning">Editar</button>
                </a>

                <form action="{{ route('paquetes.destroy', $Paquete->id) }}" method="POST" style="display:inline;">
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