<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Entradas</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .dashboard-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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

        .filter-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1rem;
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .filter-container select, .filter-container input {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            flex: 1;
            min-width: 180px;
        }

        .filter-container button {
            padding: 0.5rem 1.5rem;
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .filter-container button:hover {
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

        .btn-delete {
            background: none;
            color: red;
            border: none;
            cursor: pointer;
            text-decoration: underline;
            font-size: 0.9rem;
        }

        .btn-delete:hover {
            color: darkred;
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

        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
            }
            
            .filter-container select, .filter-container input, .filter-container button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
@extends('layouts.app')

<main class="dashboard-container">
    <section>
        <div class="sticky-header">
            <h1 class="text-2xl font-bold" style="margin: 0; color: var(--primary-color);">Lista de Entradas</h1>
            <a href="{{ route('entradas.create') }}" class="create-button">Nueva Entrada</a>
        </div>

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

        <!-- Filtros -->
        <form method="GET" action="{{ route('entradas.index') }}" class="filter-container">
            <select name="producto_id">
                <option value="">Todos los productos</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" {{ request('producto_id') == $producto->id ? 'selected' : '' }}>
                        {{ $producto->nombre }}
                    </option>
                @endforeach
            </select>

            <select name="proveedor_id">
                <option value="">Todos los proveedores</option>
                @foreach ($proveedores as $proveedor)
                    <option value="{{ $proveedor->id }}" {{ request('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                        {{ $proveedor->nombre }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}">
            <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}">

            <button type="submit"><i class="fas fa-search"></i> Filtrar</button>
            <a href="{{ route('entradas.index') }}" class="btn-delete">Limpiar</a>
        </form>

        <!-- Tabla de Entradas -->
        <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>Producto</th>
                    <th>Proveedor</th>
                    <th>Cantidad</th>
                    <th>Precio Compra</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($entradas as $entrada)
                    <tr>
                        <td>{{ $entrada->producto->nombre }}</td>
                        <td>{{ $entrada->proveedor->nombre }}</td>
                        <td>{{ $entrada->cantidad }}</td>
                        <td>${{ number_format($entrada->precio_compra, 2) }}</td>
                        <td>{{ $entrada->fecha_entrada }}</td>
                        <td>
                        <a href="{{ route('entradas.edit', $entrada->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                            </a>
                            <form action="{{ route('entradas.destroy', $entrada->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: gray;">No hay entradas registradas.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
