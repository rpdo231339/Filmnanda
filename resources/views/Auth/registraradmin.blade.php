<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Administrador</title>
</head>
<body>
@extends('layouts.app')
@section('content')

<h1>REGISTRO DE ADMINISTRADOR</h1>

<form action="{{ route('registro.admin.store') }}" method="POST">
 @csrf

    <input type="text" name="name" placeholder="Nombre" class="form-control" >
    <br>

    <input type="email" name="email" placeholder="Correo" class="form-control" >
    <br>

    <input type="text" name="phone" placeholder="Teléfono" class="form-control" >
    <br>

    <input type="password" name="password" placeholder="Contraseña" class="form-control" >
    <br>

    <input type="password" name="password_confirmation" placeholder="Confirmar Contraseña" class="form-control" >
    <br>

    <button type="submit" class="btn btn-success">Guardar Administrador</button>
    <a href="{{ route('admindashboard') }}" class="btn btn-secondary">regresar</a>
</form>
@endsection
</body>
</html>