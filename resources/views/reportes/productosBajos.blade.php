<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Productos con Bajo Stock</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .section-title {
            text-align: center;
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 2rem;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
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

        .low-stock {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: bold;
            padding: 0.3rem 0.75rem;
            border-radius: 4px;
        }

        .normal-stock {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: bold;
            padding: 0.3rem 0.75rem;
            border-radius: 4px;
        }

        .filter-container {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-container select {
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .filter-container select:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
                align-items: center;
            }
            
            .filter-container select,
            .btn-primary {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
    @extends('layouts.app')

        <section>
            <h1 class="section-title"><i class="fas fa-exclamation-triangle"></i> Productos con Bajo Stock</h1>

            <!-- Filtros de Ordenamiento -->
            <form method="GET" action="{{ route('reportes.productosBajos') }}" class="filter-container">
                <select name="orden" onchange="this.form.submit()">
                    <option value="asc" {{ request('orden') == 'asc' ? 'selected' : '' }}>Stock: Menor a Mayor</option>
                    <option value="desc" {{ request('orden') == 'desc' ? 'selected' : '' }}>Stock: Mayor a Menor</option>
                </select>
            </form>

            <!-- Tabla de Productos -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productos as $producto)
                            <tr>
                                <td>{{ $producto->nombre }}</td>
                                <td>
                                    <span class="{{ $producto->stock <= 5 ? 'low-stock' : 'normal-stock' }}">
                                        {{ $producto->stock }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" style="text-align: center; color: gray;">No hay productos con bajo stock.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>
