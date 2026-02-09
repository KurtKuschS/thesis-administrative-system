<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestión de Usuarios</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

</head>

<body>
@extends('layouts.app')

<main class="dashboard-container">
    <section>
        <h1 class="text-2xl font-bold" style="text-align: center;">Gestión de Usuarios</h1>

        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">Crear Usuario</a>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Roles</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ $usuario->getRoleNames()->implode(', ') }}</td>
                <td>
                    <a href="{{ route('usuarios.edit', $usuario->id) }}">Editar</a>
                    <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center; color: gray;">No hay usuarios registrados.</td>
            </tr>
        @endforelse
    </tbody>
</table>

    </section>
</main>
</body>

</html>
