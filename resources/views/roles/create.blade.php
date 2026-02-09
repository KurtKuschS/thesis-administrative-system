<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Nuevo Rol</title>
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
            <h1 style="text-align: center;">Crear Nuevo Rol</h1>
            
            <form action="{{ route('roles.store') }}" method="POST" style="max-width: 500px; margin: 0 auto;">
                @csrf
                <div style="margin-bottom: 1rem;">
                    <label for="name">Nombre del Rol:</label>
                    <input type="text" name="name" id="name" required style="width: 100%; padding: 8px;">
                </div>

                <h3 style="margin-bottom: 1rem;">Permisos:</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    @foreach ($permissions as $permission)
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">
                            {{ $permission->name }}
                        </label>
                    @endforeach
                </div>

                <button type="submit" style="margin-top: 1rem; width: 100%; padding: 10px; background-color: var(--accent-color); color: white; border: none; border-radius: 5px; cursor: pointer;">Guardar Rol</button>
            </form>
        </section>
    </main>
</body>
</html>