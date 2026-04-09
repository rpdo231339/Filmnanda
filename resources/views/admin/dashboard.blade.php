<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
</head>
<body>
@extends('layouts.app')
@section('content')

<h1>PANEL DE ADMINISTRADOR</h1>

<a href="{{ route('registro.admin') }}">
    <button class="btn btn-info">Registrar Administrador</button>
</a>

<a href="{{ route('usuarios.index') }}">
    <button class="btn btn-info">Administrar Usuarios</button>
</a>

<a href="{{ route('reservaciones.admin') }}">
    <button class="btn btn-info">Administrar Reservaciones</button>
</a>

<br><br>

<a href="{{ route('paquetes.index') }}">
    <button class="btn btn-primary">Ir a Paquetes</button>
</a>



<form action="{{ route('cerrar') }}" method="POST" class="mt-3">
    @csrf
    <button type="submit" class="btn btn-danger">Cerrar sesión</button>
</form>

@endsection
</body>
</html>