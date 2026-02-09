<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Proveedores</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .dashboard-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        section {
            flex: 1;
            padding: 1rem;
        }

        .sticky-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 1rem;
            z-index: 10;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
        }

        .create-button {
            padding: 10px 15px;
            background-color: var(--accent-color);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
        }

        .create-button:hover {
            background-color: var(--primary-color);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            margin-top: 1rem;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table thead tr {
            background-color: var(--accent-color);
            color: white;
        }

        table th, table td {
            padding: 1rem;
            text-align: left;
            border: 1px solid #ddd;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        .actions a:hover, .actions button:hover {
            text-decoration: underline;
        }

        .pagination {
            margin-top: 1rem;
            text-align: center;
        }

        .pagination a {
            color: var(--accent-color);
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
        }

        .pagination a:hover {
            background-color: #f1f1f1;
        }

        .search-filter-container {
            margin: 1rem 0;
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-form input {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            flex: 1;
            min-width: 200px;
        }

        .search-form button {
            padding: 0.5rem 1.5rem;
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .search-form button:hover {
            background-color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }
            
            .search-form input,
            .search-form button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
@extends('layouts.app')

    <main class="dashboard-container">
        <section>
            <!-- Encabezado -->
            <div class="sticky-header">
                <h1 class="text-2xl font-bold" style="margin: 0; color: var(--primary-color);">Proveedores</h1>
                <a href="{{ route('proveedores.create') }}" class="create-button">Crear Proveedor</a>
            </div>

            <!-- Mensajes de éxito -->
            @if (session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: '{{ session('success') }}',
                        confirmButtonText: 'Aceptar'
                    });
                </script>
            @endif

            <!-- Buscador -->
            <div class="search-filter-container">
                <form action="{{ route('proveedores.index') }}" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Buscar proveedor..." value="{{ request('search') }}">
                    <button type="submit">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </form>
            </div>

            <!-- Tabla de Proveedores -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proveedores as $proveedor)
                            <tr>
                                <td>{{ $proveedor->nombre }}</td>
                                <td>{{ $proveedor->email }}</td>
                                <td>{{ $proveedor->telefono }}</td>
                                <td>{{ $proveedor->direccion }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('proveedores.edit', $proveedor) }}" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este proveedor?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: gray;">No hay proveedores disponibles.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="pagination">
                {{ $proveedores->links() }}
            </div>
        </section>
    </main>
</body>
</html>
