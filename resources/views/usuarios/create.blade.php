<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crear Usuario</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>

<body>
@extends('layouts.app')

<main class="dashboard-container">
    <section>
        <h1 class="text-2xl font-bold" style="text-align: center;">Crear Usuario</h1>

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            <label for="name">Nombre:</label>
            <input type="text" name="name" required>

            <label for="email">Email:</label>
            <input type="email" name="email" required>

            <label for="password">Contraseña:</label>
            <input type="password" name="password" required>

            <label for="role">Rol:</label>
            <select name="role" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
            </select>

            <button type="submit">Crear Usuario</button>
        </form>
    </section>
</main>
</body>

</html>
