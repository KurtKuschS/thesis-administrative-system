<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ventas por Fechas</title>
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

        .filter-container {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-container input {
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .filter-container input:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .filter-container button {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-color);
        }

        .btn-secondary {
            background-color: #f8f9fa;
            color: var(--primary-color);
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            border-color: var(--accent-color);
            color: var(--accent-color);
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

        .total-container {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
                align-items: center;
            }
            
            .filter-container input,
            .filter-container button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
    @extends('layouts.app')

        <section>
            <h1 class="section-title"><i class="fas fa-cash-register"></i> Ventas por Fechas</h1>

            <!-- Filtros -->
            <form method="GET" action="{{ route('reportes.ventas') }}" class="filter-container">
                <input type="date" name="fecha_inicio" id="fecha_inicio" required value="{{ request('fecha_inicio') }}">
                <input type="date" name="fecha_fin" id="fecha_fin" required value="{{ request('fecha_fin') }}">
                <button type="submit" class="btn-primary"><i class="fas fa-search"></i> Generar Reporte</button>
                <a href="{{ route('reportes.ventas') }}" class="btn-secondary"><i class="fas fa-times"></i> Limpiar</a>
            </form>

            <!-- Tabla de Reportes -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pedido</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ventas as $venta)
                            <tr>
                                <td>{{ $venta->id }}</td>
                                <td>{{ $venta->cliente->nombre_cliente }}</td>
                                <td>${{ number_format($venta->total_bruto, 2) }}</td>
                                <td>{{ $venta->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: gray;">No se encontraron ventas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Total de Ventas -->
            @if ($ventas->count() > 0)
                <div class="total-container">
                    <p>Total de Ventas: ${{ number_format($ventas->sum('total_bruto'), 2) }}</p>
                </div>
            @endif
        </section>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Configurar las fechas iniciales
            const fechaInicio = document.getElementById("fecha_inicio");
            const fechaFin = document.getElementById("fecha_fin");

            // Evitar que se seleccione una fecha de fin menor a la fecha de inicio
            fechaInicio.addEventListener("change", function () {
                fechaFin.min = fechaInicio.value;
            });

            fechaFin.addEventListener("change", function () {
                fechaInicio.max = fechaFin.value;
            });
        });
    </script>
</body>
</html>
