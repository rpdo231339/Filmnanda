<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Filmanda</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
@include('partials.alerts')
@extends('layouts.app')
@section('content')
<h1>Filmnanda</h1>
<h3>INICIO DE SESIÓN</h3>
<form action="{{ route('acceso.store') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Correo" class="form-control" required>
    <br>
    <input type="password" name="password" placeholder="Contraseña" class="form-control" required>
    <br>
    <button type="submit" class="btn btn-primary">Enviar</button>
</form>
<br>
<a href="{{ route('registro') }}">¿No tienes cuenta? Registrate</a>

@endsection
</body>
</html>
