<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reportes y Estadísticas</title>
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

        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
            justify-items: center;
        }

        .report-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            width: 100%;
            max-width: 320px;
            height: 220px;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            background-color: var(--accent-light);
        }

        .report-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--accent-color);
        }

        .report-card:hover i {
            color: var(--primary-color);
        }

        .report-card h2 {
            font-size: 1.5rem;
            margin: 0.5rem 0;
        }

        .report-card p {
            font-size: 1rem;
            color: gray;
        }

        @media (max-width: 768px) {
            .report-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<!DOCTYPE html>
<html lang="es">
<head>
    <!-- ... (mantén todo el head igual) ... -->
</head>

<body>
    <div class="dashboard-container">
    @extends('layouts.app')

        <section>
            <h1 class="section-title"><i class="fas fa-chart-pie"></i> Reportes y Estadísticas</h1>

            <div class="report-grid">
                <!-- Tarjeta nueva para ventas por producto -->
                <a href="{{ route('reportes.ventas-productos') }}" class="report-card">
                    <i class="fas fa-box-open"></i>
                    <h2>Ventas por Producto</h2>
                    <p>Consulta ventas desglosadas por producto</p>
                </a>

                <!-- Resto de tus tarjetas existentes -->
                <a href="{{ route('reportes.productosBajos') }}" class="report-card">
                    <i class="fas fa-boxes"></i>
                    <h2>Productos Bajos</h2>
                    <p>Consulta productos con bajo inventario.</p>
                </a>

                <a href="{{ route('reportes.ventas') }}" class="report-card">
                    <i class="fas fa-cash-register"></i>
                    <h2>Ventas por Fechas</h2>
                    <p>Consulta ventas por fechas seleccionadas.</p>
                </a>

                <a href="{{ route('reportes.entradas') }}" class="report-card">
                    <i class="fas fa-truck-loading"></i>
                    <h2>Entradas por Fechas</h2>
                    <p>Consulta entradas de inventario.</p>
                </a>
            </div>
        </section>
    </div>
</body>
</html>
