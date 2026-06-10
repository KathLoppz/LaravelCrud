<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mascotas</title>
</head>
<body>
    <h1>Lista de mascotas</h1>
    <a href="{{ route('mascotas.create') }}">+nueva mascotas</a>

    <table border=1>
        <thead>
            <td>id</td>
            <td>nombre</td>
            <td>raza</td>
            <td>edad</td>
            <td>inyeccion</td>
            <td>operaciones</td>
        </thead>
        <tbody>
            @forelse($mascotas as $mascotas)
            <tr>
                <td>{{ $mascotas->id }}</td>
                <td>{{ $mascotas->nombre }}</td>
                <td>{{ $mascotas->raza }}</td>
                <td>{{ $mascotas->edad }}</td>
                <td>{{ $mascotas->inyeccion }}</td>
                <td>
                    <a href="{{ route('mascotas.edit', $mascotas) }}">Editar</a>
                    <form action="{{ route('mascotas.destroy', $mascotas) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button>Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td>no hay mascotas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>