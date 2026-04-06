<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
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

<h1>Usuarios del sistema</h1>

<div class="d-flex justify-content-end mb-2">
    <a href="{{ route('usuarios.create') }}">
        <button class="btn btn-success mb-3">
            Nuevo usuario
        </button>
    </a>
</div>

@include('partials.alerts')

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($usuarios as $usuario)
        <tr>
            <td>{{ $usuario->id }}</td>
            <td>{{ $usuario->name }}</td>
            <td>{{ $usuario->email }}</td>
            <td>{{ $usuario->phone }}</td>
            <td>
                @if($usuario->is_admin)
                    Administrador
                @else
                    Usuario
                @endif
            </td>
            <td>
                <a href="{{ route('usuarios.edit', $usuario->id) }}">
                    <button class="btn btn-warning">Editar</button>
                </a>

                <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" style="display:inline;">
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