<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Paquetes</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

<h2>Editar Paquete</h2>

<form action="{{ route('paquetes.update', $paquete->id) }}" method="POST">
    @csrf
    @method('PUT')
    Nombre:
    <input type="text" name="nombre" value="{{ $paquete->nombre }}" class="form-control"><br>
    Descripción:
    <input type="text" name="descripcion" value="{{ $paquete->descripcion }}" class="form-control"><br>
    Precio:
    <input type="text" name="precio" value="{{ $paquete->precio }}" class="form-control"><br>
    <button class="btn btn-primary" type="submit">Actualizar</button>
</form>
    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('paquetes.index')}}">
    <button class="btn btn-danger">Regresar</button>
        </a>
    </div>
@endsection
</body>
</html>