<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Editar Usuario</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

</head>

<body>
@extends('layouts.app')

<main class="dashboard-container">
    <section>
        <h1 class="text-2xl font-bold" style="text-align: center; color: var(--primary-color);">Editar Usuario</h1>

        <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST" style="max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
            @csrf
            @method('PUT')

            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ $usuario->name }}" readonly>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ $usuario->email }}" readonly>

            <label for="roles">Roles</label>
            <select id="roles" name="roles[]" multiple required>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" {{ $usuario->hasRole($role->name) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="create-button">Actualizar</button>
        </form>
    </section>
</main>
</body>

</html>
