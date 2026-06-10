<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create mascotas</title>
</head>
<body>
    <h1>editar mascota</h1>
    <form action="{{ route('mascotas.update', $mascota) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $mascota->nombre) }}"><br>
        <label for="">Raza</label>
        <input type="text" name="raza" value="{{ old('raza', $mascota->raza) }}"><br>
        <label for="">Edad</label>
        <input type="numbre" name="edad" value="{{ old('edad', $mascota->edad) }}"><br>
        <label for="">Inyeccion</label>
        <input type="text" name="inyeccion" value="{{ old('inyeccion', $mascota->inyeccion) }}"><br>
        <button type="submit">Guardar</button>
        <a href="{{ route('mascotas.index')}}">Cancelar</a>
    </form> 
</body>
</html>