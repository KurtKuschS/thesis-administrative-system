<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Historial de Actividades</title>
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
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .filter-container {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .search-form input,
        .search-form select {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            min-width: 200px;
        }

        .search-form button {
            background-color: var(--accent-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .search-form button:hover {
            background-color: var(--primary-color);
        }

        .table-container {
            overflow-x: auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background-color: var(--accent-color);
            color: white;
        }

        table th {
            padding: 1rem;
            text-align: left;
            font-weight: 500;
        }

        table td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
        }

        pre {
            margin: 0;
            font-family: inherit;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .pagination {
            margin-top: 1.5rem;
            text-align: center;
        }

        .pagination a {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            color: var(--accent-color);
            border-radius: 4px;
            transition: background 0.3s;
        }

        .pagination a:hover {
            background: #f0f0f0;
        }

        @media (max-width: 768px) {
            
            .search-form {
                flex-direction: column;
            }
            
            .search-form input,
            .search-form select,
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
            <div class="sticky-header">
                <h1 style="margin: 0; color: var(--primary-color);">
                    <i class="fas fa-history"></i> Historial de Actividades
                </h1>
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

            <div class="filter-container">
                <form method="GET" action="{{ route('historial.index') }}" class="search-form">
                    <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}" placeholder="Fecha Inicio">
                    <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}" placeholder="Fecha Fin">
                    <button type="submit"><i class="fas fa-search"></i> Filtrar</button>
                    <a href="{{ route('historial.index') }}" class="btn-delete">Limpiar</a>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Módulo</th>
                            <th>Datos Anteriores</th>
                            <th>Datos Nuevos</th>
                            <th>Fecha</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($historial as $registro)
                            <tr>
                                <td>{{ $registro->user->name ?? 'Sistema' }}</td>
                                <td>{{ $registro->accion }}</td>
                                <td>{{ $registro->modelo }}</td>
                                <td>
                                    <pre>{{ json_encode($registro->datos_anteriores, JSON_PRETTY_PRINT) }}</pre>
                                </td>
                                <td>
                                    <pre>{{ json_encode($registro->datos_nuevos, JSON_PRETTY_PRINT) }}</pre>
                                </td>
                                <td>{{ $registro->created_at->format('d-m-Y H:i:s') }}</td>
                                <td>{{ $registro->ip }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $historial->links() }}
            </div>
        </section>
    </main>
</body>
</html>