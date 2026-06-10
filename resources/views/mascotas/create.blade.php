<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create mascotas</title>
</head>
<body>
    <h1>nueva mascota</h1>
    <form action="{{ route('mascotas.store') }}" method="POST">
        @csrf
        <label for="">Nombre</label>
        <input type="text" name="nombre"><br>
        <label for="">Raza</label>
        <input type="text" name="raza"><br>
        <label for="">Edad</label>
        <input type="numbre" name="edad"><br>
        <label for="">Inyeccion</label>
        <input type="text" name="inyeccion"><br>
        <button type="submit">Guardar</button>
        <a href="{{ route('mascotas.index')}}">Cancelar</a>
    </form>
</body>
</html>