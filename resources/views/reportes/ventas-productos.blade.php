<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas por Producto</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .text-center {
            text-align: center;
        }

        .error {
            color: #dc3545;
            font-weight: bold;
        }

        #loading {
            transition: all 0.3s ease;
            font-weight: bold;
        }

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
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-container select,
        .filter-container button {
            padding: 0.75rem;
            border: 2px solid var(--accent-color);
            border-radius: 6px;
            font-size: 1rem;
        }

        .filter-container button {
            background-color: var(--accent-color);
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .filter-container button:hover {
            background-color: var(--primary-color);
        }

        .chart-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .chart-wrapper {
            position: relative;
            height: 400px;
            margin-top: 1rem;
        }

        .sales-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }

        .sales-table th,
        .sales-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .sales-table th {
            background-color: var(--accent-color);
            color: white;
        }

        .sales-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .sales-table tr:hover {
            background-color: #f1f1f1;
        }

        .back-button {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.75rem 1.5rem;
            background-color: #f8f9fa;
            color: var(--primary-color);
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .back-button:hover {
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
            }

            .chart-wrapper {
                height: 300px;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        @extends('layouts.app')

        <section>
            <a href="{{ route('reportes.index') }}" class="back-button">
                <i class="fas fa-arrow-left"></i> Volver a Reportes
            </a>

            <h1 class="section-title"><i class="fas fa-box-open"></i> Ventas por Producto</h1>

            <div class="filter-container">
                <select id="year-select">
                    @for($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>

                <select id="month-select">
                    @foreach(['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'] as $key => $month)
                        <option value="{{ $key + 1 }}" {{ ($key + 1) == date('n') ? 'selected' : '' }}>{{ $month }}</option>
                    @endforeach
                </select>

                <button onclick="loadData()">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
            </div>

            <div class="chart-container">
                <h2><i class="fas fa-chart-bar"></i> Top 10 Productos Más Vendidos</h2>
                <div class="chart-wrapper">
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>

            <div id="debug-info" class="debug-container" style="display: none;">
                <h3>Información de Depuración</h3>
                <pre id="debug-data"></pre>
            </div>

            <div class="filter-container">
                <!-- Buscador de Producto -->
                <input type="text" id="search-product" placeholder="Buscar producto..." class="filter-input">

                <select name="categoria">
                    <option value="">Todas las categorías</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ request('categoria') == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>

                <select name="marca">
                    <option value="">Todas las marcas</option>
                    @foreach ($marcas as $marca)
                        <option value="{{ $marca->id }}" {{ request('marca') == $marca->id ? 'selected' : '' }}>
                            {{ $marca->nombre }}
                        </option>
                    @endforeach
                </select>

                <!-- Botón para Filtrar -->
                <button onclick="loadData()">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
            </div>


            <div class="chart-container">
                <h2><i class="fas fa-table"></i> Detalle de Ventas por Producto</h2>
                <table class="sales-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Formato</th>
                            <th>Categoría</th>
                            <th>Unidades Vendidas</th>
                            <th>Total Ventas</th>
                            <th>Promociones</th>
                        </tr>
                    </thead>
                    <tbody id="sales-data">
                        <!-- Los datos se cargarán aquí via JavaScript -->
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div id="loading"
        style="display: none; text-align: center; padding: 10px; background: #f8f9fa; border-radius: 5px; margin: 10px 0;">
        <i class="fas fa-spinner fa-spin"></i> Cargando datos...
    </div>

    <script>
        let topProductsChart;
        let isLoading = false;

        document.addEventListener('DOMContentLoaded', function () {
            // Inicializar gráfico
            const ctx = document.getElementById('topProductsChart').getContext('2d');
            topProductsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Unidades Vendidas',
                        data: [],
                        backgroundColor: 'rgba(75, 192, 192, 0.7)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // Carga inicial
            loadData();
        });

        async function loadData() {
            try {
                const year = document.getElementById('year-select').value;
                const month = document.getElementById('month-select').value;
                const marca = document.querySelector('[name="marca"]').value;  // Obtén el valor de marca
                const categoria = document.querySelector('[name="categoria"]').value;  // Obtén el valor de categoría

                // Construir la URL con los parámetros de filtrado
                const url = `https://kenopet.cl/kenoweb/public/reportes/ventas-productos-data?year=${year}&month=${month}&marca=${marca}&categoria=${categoria}`;

                const response = await fetch(url);

                // Verificar si la respuesta es válida
                if (!response.ok) {
                    throw new Error(`Error al cargar los datos: ${response.statusText}`);
                }

                const data = await response.json();

                // Mostrar datos de depuración si están disponibles
                if (data._debug) {
                    document.getElementById('debug-info').innerHTML =
                        `<pre>${JSON.stringify(data._debug, null, 2)}</pre>`;
                }

                // Actualizar el gráfico de productos más vendidos
                if (data.topProducts && data.topProducts.length > 0) {
                    topProductsChart.data.labels = data.topProducts.map(p => p.nombre || 'Sin nombre');
                    topProductsChart.data.datasets[0].data = data.topProducts.map(p => p.cantidad || 0);
                    topProductsChart.update();
                }

                // Actualizar la tabla con los productos
                const tbody = document.getElementById('sales-data');
                if (data.allProducts && data.allProducts.length > 0) {
                    tbody.innerHTML = data.allProducts.map(product => `
                <tr>
                    <td>${product.nombre || 'Sin nombre'}</td>
                    <td>${product.formato || 'Sin formato'}</td>
                    <td>${product.categoria || 'Sin categoría'}</td>
                    <td>${product.cantidad || 0}</td>
                    <td>$${(product.total_venta || 0).toLocaleString('es-CL')}</td>
                    <td>${product.regalos || 0}</td> <!-- Mostrar el número de regalos/promociones -->
                </tr>
            `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="6">No hay datos para mostrar</td></tr>'; // Ajusta el colspan
                }

            } catch (error) {
                console.error('Error:', error);
                alert('Error al cargar los datos: ' + error.message);
            }
        }




        // Funciones auxiliares
        function toggleLoading(show) {
            const loadingElement = document.getElementById('loading');
            if (loadingElement) {
                loadingElement.style.display = show ? 'block' : 'none';
            }
        }

        function updateChart(products) {
            if (!products || !Array.isArray(products)) return;

            topProductsChart.data.labels = products.map(p => p.nombre || 'Sin nombre');
            topProductsChart.data.datasets[0].data = products.map(p => p.cantidad || 0);
            topProductsChart.update();
        }

        function updateTable(products) {
            const tbody = document.getElementById('sales-data');
            if (!tbody) return;

            if (!products || !Array.isArray(products) || products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No se encontraron datos</td></tr>';
                return;
            }

            tbody.innerHTML = products.map(product => `
            <tr>
                <td>${product.nombre || 'Sin nombre'}</td>
                <td>${product.formato || 'Sin formato'}</td>
                <td>${product.categoria || 'Sin categoría'}</td>
                <td>${product.cantidad || 0}</td>
                <td>$${(product.total_venta || 0).toLocaleString('es-CL')}</td>
            </tr>
        `).join('');
        }

        function showError(message) {
            alert(`Error: ${message}`);
            const tbody = document.getElementById('sales-data');
            if (tbody) {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center error">${message}</td></tr>`;
            }
        }

        // Hacer la función accesible para el botón
        window.loadData = loadData;
    </script>
</body>

</html>