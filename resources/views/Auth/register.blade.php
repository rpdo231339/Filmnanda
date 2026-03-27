<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Filmanda</title>
</head>
<body>
@include('partials.alerts')
@extends('layouts.app')
@section('content')
<h1>Filmnanda</h1>
<h3>REGISTRO</h3>

<form action="{{ route('registro.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Nombre" class="form-control" required>
    <br>
    <input type="email" name="email" placeholder="Correo" class="form-control" required>
    <br>
    <input type="text" name="phone" placeholder="Teléfono" class="form-control" required>
    <br>
    <input type="password" name="password" placeholder="Contraseña" class="form-control" required>
    <br>
    <input type="password" name="password_confirmation" placeholder="Confirmar Contraseña" class="form-control" required>
    <br>
    <br>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>

<br>
<a href="{{ route('acceso') }}">Volver al login</a>

@endsection

</body>
</html>