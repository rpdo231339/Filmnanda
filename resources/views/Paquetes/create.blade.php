<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Paquetes</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
    @include('partials.alerts')
<h2>Crear Paquete</h2>

<form action="{{ route('paquetes.store') }}" method="POST">
    @csrf
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-photo-film"></i>  </span>
        <input type="text" name="nombre" placeholder="Nombre"  class="form-control" >
    </div>
    
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1"> <i class="fa-brands fa-readme"></i></span>
        <input type="text" name="descripcion"  placeholder="Descripción" class="form-control"><br>
    </div>

    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1"> <i class="fa-solid fa-dollar-sign"></i> </span>
        <input type="number" name="precio" placeholder="Precio"  class="form-control">
    </div>
    <button class="btn btn-success" type="submit">Guardar</button>
</form>
    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('paquetes.index')}}">
    <button class="btn btn-danger">Regresar</button>
        </a>
</div>  
@endsection
</body>
</html>