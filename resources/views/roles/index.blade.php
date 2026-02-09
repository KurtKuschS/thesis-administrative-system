<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Roles</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <ul class="nav-list">
            <li><a href="{{ route('dashboard') }}">Inicio</a></li>
            <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
            <li><a href="{{ route('roles.index') }}">Roles</a></li>
        </ul>
    </header>

    <main class="dashboard-container">
        <section>
            <h1 style="text-align: center;">Gestión de Roles</h1>
            <a href="{{ route('roles.create') }}" class="register-button" style="display: inline-block; margin-bottom: 1rem;">Crear Nuevo Rol</a>

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Permisos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>{{ $role->name }}</td>
                            <td>{{ $role->permissions->pluck('name')->implode(', ') }}</td>
                            <td class="actions">
                                <a href="{{ route('roles.edit', $role->id) }}">Editar</a>
                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background-color: red; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: gray;">No hay roles registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>