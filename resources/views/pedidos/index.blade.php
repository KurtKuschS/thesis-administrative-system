<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pedidos</title>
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
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
            transition: background-color 0.3s;
        }

        .create-button:hover {
            background-color: var(--primary-color);
        }

        .table-container {
            overflow-x: auto;
            margin-top: 1rem;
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

        table th,
        table td {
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

        .actions a,
        .actions button {
            color: var(--primary-color);
            text-decoration: none;
            cursor: pointer;
            transition: color 0.3s;
        }

        .actions a:hover,
        .actions button:hover {
            color: var(--accent-color);
        }

        .delete-button {
            background: none;
            color: red;
            border: none;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .delete-button:hover {
            color: darkred;
        }

        /* Estilos para la paginación */
        .pagination {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
        }

        .pagination .pagination {
            display: flex;
            list-style: none;
            padding: 0;
        }

        .pagination li {
            margin: 0 0.25rem;
        }

        .pagination a,
        .pagination span {
            padding: 0.5rem 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: var(--primary-color);
        }

        .pagination a:hover {
            background-color: #f1f1f1;
        }

        .pagination .active span {
            background-color: var(--accent-color);
            color: white;
            border-color: var(--accent-color);
        }

        /* Reducir el tamaño de las flechas */
        .pagination .page-link {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }


        @media (max-width: 768px) {
            .table-container {
                border-radius: 0;
                box-shadow: none;
            }

            table {
                font-size: 0.875rem;
            }

            table th,
            table td {
                padding: 0.75rem;
            }
        }
    </style>
</head>

<body>
    @extends('layouts.app')

    <div class="dashboard-container">
        <section>
            <div class="sticky-header">
                <h1 style="margin: 0; color: var(--primary-color);">
                    <i class="fas fa-shopping-cart"></i> Pedidos
                </h1>
                <a href="{{ route('pedidos.create') }}" class="create-button">
                    <i class="fas fa-plus"></i> Crear Pedido
                </a>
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

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total Neto</th>
                            <th>Total Bruto</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pedidos as $pedido)
                            <tr>
                                <td>{{ $pedido->id }}</td>
                                <td>{{ $pedido->cliente->nombre_cliente }}</td>
                                <td>${{ number_format($pedido->total_neto, 2) }}</td>
                                <td>${{ number_format($pedido->total_bruto, 2) }}</td>
                                <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('pedidos.show', $pedido) }}" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-button"
                                                onclick="return confirm('¿Estás seguro de eliminar este pedido?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: gray; padding: 2rem;">
                                    No hay pedidos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $pedidos->appends(request()->query())->links() }}
            </div>
        </section>
    </div>
</body>

</html>