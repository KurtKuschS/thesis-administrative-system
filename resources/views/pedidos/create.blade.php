<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crear Pedido</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 60px; /* Offset para navbar fijo */
        }

        /* Filtros responsivos */
        .filter-group {
            margin-bottom: var(--spacing-lg);
        }

        .filter-group label {
            display: block;
            margin-bottom: var(--spacing-xs);
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-md);
        }

        #cliente_search, #fecha_pedido {
            width: 100%;
            padding: var(--spacing-md);
            border: 2px solid var(--accent-color);
            border-radius: var(--border-radius-md);
            font-size: 1rem;
            transition: var(--transition-normal);
        }

        #cliente_search:focus, #fecha_pedido:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.1);
        }

        #clientes_select {
            border: 2px solid var(--accent-color);
            border-radius: var(--border-radius-md);
            background: white;
            max-height: 150px;
            overflow-y: auto;
        }

        /* Tabla de productos responsiva */
        .products-table-container {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin: var(--spacing-lg) 0;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px; /* Ancho mínimo para scroll horizontal */
        }

        .products-table thead {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%);
            color: var(--text-light);
        }

        .products-table th,
        .products-table td {
            padding: var(--spacing-md);
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .products-table th {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .products-table tbody tr {
            transition: var(--transition-normal);
        }

        .products-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        .products-table tbody tr:hover {
            background-color: #f1f5f9;
        }

        .products-table input[type="checkbox"] {
            transform: scale(1.2);
            accent-color: var(--accent-color);
        }

        .products-table input[type="number"] {
            padding: var(--spacing-xs) var(--spacing-sm);
            border: 1px solid #e2e8f0;
            border-radius: var(--border-radius-sm);
            text-align: center;
            width: 80px;
        }

        .products-table input[type="number"]:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        /* Vista de cards para móvil */
        .products-mobile-cards {
            display: none;
        }

        .product-mobile-card {
            background: white;
            margin-bottom: var(--spacing-md);
            padding: var(--spacing-md);
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--accent-color);
        }

        .product-mobile-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-sm);
        }

        .product-mobile-card h4 {
            margin: 0;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .product-mobile-card .price {
            color: var(--accent-color);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .product-mobile-card .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-sm);
            margin: var(--spacing-sm) 0;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .product-mobile-card .inputs {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: var(--spacing-sm);
            margin-top: var(--spacing-md);
            align-items: end;
        }

        .product-mobile-card .inputs input[type="checkbox"] {
            transform: scale(1.3);
            margin: 0;
        }

        /* Media queries para responsive */
        @media (max-width: 900px) {
            .products-table-container {
                overflow-x: auto;
                margin: var(--spacing-md) calc(-1 * var(--spacing-md));
                border-radius: 0;
            }
            
            .products-table th,
            .products-table td {
                padding: var(--spacing-sm);
                font-size: 0.875rem;
            }
        }

        @media (max-width: 640px) {
            .filter-row {
                grid-template-columns: 1fr;
            }

            .products-table-container {
                display: none;
            }

            .products-mobile-cards {
                display: block;
                margin: var(--spacing-md) 0;
            }

            .form-container {
                margin: var(--spacing-sm);
                padding: var(--spacing-md);
            }

            .button-group {
                flex-direction: column;
                gap: var(--spacing-md);
            }

            .btn-primary,
            .btn-cancel {
                width: 100%;
                text-align: center;
                padding: var(--spacing-md);
            }
        }

        /* Ocultar elementos innecesarios en móvil */
        @media (max-width: 480px) {
            .dashboard-container {
                padding-top: 60px;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        @extends('layouts.app')

        <section>
            <div class="form-container">
                <h1 class="form-title"><i class="fas fa-plus-circle"></i> Crear Pedido</h1>

                <form action="{{ route('pedidos.store') }}" method="POST">
                    @csrf

                    <div class="filter-group">
                        <div class="filter-row">
                            <div>
                                <label for="cliente_search">Buscar Cliente (por local)</label>
                                <input type="text" id="cliente_search" name="cliente_search"
                                    placeholder="Escribe el nombre del local..." autocomplete="off" required
                                    oninput="filtrarClientes()">
                                <select id="clientes_select" size="5" style="display:none; width:100%; margin-top:5px;">
                                    @foreach ($clientes as $cliente)
                                        <option value="{{ $cliente->id }}" data-nombre="{{ $cliente->nombre_local }}">
                                            {{ $cliente->nombre_local }} ({{ $cliente->nombre_cliente }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" id="cliente_id" name="cliente_id">
                            </div>

                            <div>
                                <label for="fecha_pedido">Fecha del pedido</label>
                                <input type="date" id="fecha_pedido" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros de productos -->
                    <div class="filter-group">
                        <div class="filter-row">
                            <div>
                                <label for="search-product">Buscar producto</label>
                                <input type="text" id="search-product" placeholder="Buscar producto..."
                                    onkeyup="filterProducts()">
                            </div>
                            <div>
                                <label for="filter-marca">Marca</label>
                                <select id="filter-marca" onchange="filterProducts()">
                                    <option value="">Todas las Marcas</option>
                                    @foreach ($marcas as $marca)
                                        <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="filter-categoria">Categoría</label>
                                <select id="filter-categoria" onchange="filterProducts()">
                                    <option value="">Todas las Categorías</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="filter-formato">Formato</label>
                                <input type="text" id="filter-formato" placeholder="Filtrar por formato..."
                                    onkeyup="filterProducts()">
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de productos para desktop -->
                    <div class="products-table-container">
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>Seleccionar</th>
                                    <th>Producto</th>
                                    <th>Formato</th>
                                    <th>Stock</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Regalo</th>
                                </tr>
                            </thead>
                            <tbody id="product-list">
                                @foreach ($productos as $producto)
                                    <tr data-nombre="{{ strtolower($producto->nombre) }}"
                                        data-marca="{{ $producto->marca_id }}"
                                        data-categoria="{{ $producto->categoria_id }}"
                                        data-formato="{{ strtolower($producto->formato) }}">
                                        <td>
                                            <input type="checkbox" name="productos[{{ $loop->index }}][id]"
                                                value="{{ $producto->id }}" onchange="toggleInputs(this)">
                                        </td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $producto->formato }}</td>
                                        <td>{{ $producto->stock }}</td>
                                        <td>${{ number_format($producto->precio, 2) }}</td>
                                        <td>
                                            <input type="number" name="productos[{{ $loop->index }}][cantidad]" min="1"
                                                disabled>
                                        </td>
                                        <td>
                                            <input type="number" name="productos[{{ $loop->index }}][regalo]" min="0"
                                                disabled>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Cards de productos para móvil -->
                    <div class="products-mobile-cards" id="product-cards">
                        @foreach ($productos as $producto)
                            <div class="product-mobile-card" 
                                data-nombre="{{ strtolower($producto->nombre) }}"
                                data-marca="{{ $producto->marca_id }}"
                                data-categoria="{{ $producto->categoria_id }}"
                                data-formato="{{ strtolower($producto->formato) }}">
                                
                                <div class="product-mobile-card-header">
                                    <h4>{{ $producto->nombre }}</h4>
                                    <span class="price">${{ number_format($producto->precio, 2) }}</span>
                                </div>
                                
                                <div class="details">
                                    <div><strong>Formato:</strong> {{ $producto->formato }}</div>
                                    <div><strong>Stock:</strong> {{ $producto->stock }}</div>
                                </div>
                                
                                <div class="inputs">
                                    <label style="display: flex; align-items: center; gap: 8px;">
                                        <input type="checkbox" name="productos[{{ $loop->index }}][id]"
                                            value="{{ $producto->id }}" onchange="toggleInputsMobile(this)">
                                        Seleccionar
                                    </label>
                                    <div>
                                        <label style="font-size: 0.8rem; margin-bottom: 4px; display: block;">Cantidad</label>
                                        <input type="number" name="productos[{{ $loop->index }}][cantidad]" min="1"
                                            disabled style="width: 100%;">
                                    </div>
                                    <div>
                                        <label style="font-size: 0.8rem; margin-bottom: 4px; display: block;">Regalo</label>
                                        <input type="number" name="productos[{{ $loop->index }}][regalo]" min="0"
                                            disabled style="width: 100%;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar</button>
                        <a href="{{ route('pedidos.index') }}" class="btn-cancel"><i class="fas fa-times"></i>
                            Cancelar</a>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <script>
        function filterProducts() {
            const searchTerm = document.getElementById("search-product").value.toLowerCase();
            const marcaFilter = document.getElementById("filter-marca").value;
            const categoriaFilter = document.getElementById("filter-categoria").value;
            const formatoFilter = document.getElementById("filter-formato").value.toLowerCase();

            document.querySelectorAll("#product-list tr").forEach(row => {
                const nombre = row.getAttribute("data-nombre");
                const marca = row.getAttribute("data-marca");
                const categoria = row.getAttribute("data-categoria");
                const formato = row.cells[2].textContent.toLowerCase(); // Celda de formato

                const matchesSearch = nombre.includes(searchTerm);
                const matchesMarca = !marcaFilter || marca === marcaFilter;
                const matchesCategoria = !categoriaFilter || categoria === categoriaFilter;
                const matchesFormato = !formatoFilter || formato.includes(formatoFilter);

                row.style.display = (matchesSearch && matchesMarca && matchesCategoria && matchesFormato)
                    ? "table-row"
                    : "none";
            });
        }
    </script>

    <script>
        function toggleInputs(checkbox) {
            const row = checkbox.closest("tr");
            const cantidadInput = row.querySelector('input[name*="[cantidad]"]');
            const regaloInput = row.querySelector('input[name*="[regalo]"]');

            if (checkbox.checked) {
                cantidadInput.disabled = false;
                regaloInput.disabled = false;
                cantidadInput.required = true;
            } else {
                cantidadInput.disabled = true;
                regaloInput.disabled = true;
                cantidadInput.required = false;
                cantidadInput.value = "";
                regaloInput.value = "";
            }
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const clienteSearch = document.getElementById('cliente_search');
            const clienteIdInput = document.getElementById('cliente_id');
            const datalist = document.getElementById('clientes_list');

            // Cuando el usuario selecciona una opción del datalist
            clienteSearch.addEventListener('input', function () {
                const selectedOption = Array.from(datalist.options).find(
                    option => option.value === clienteSearch.value
                );

                if (selectedOption) {
                    clienteIdInput.value = selectedOption.getAttribute('data-id');
                } else {
                    clienteIdInput.value = ''; // Limpiar si no hay coincidencia
                }
            });
        });
    </script>

    <script>
        function filtrarClientes() {
            const input = document.getElementById('cliente_search');
            const select = document.getElementById('clientes_select');
            const hiddenInput = document.getElementById('cliente_id');

            // Mostrar/ocultar select según si hay texto
            if (input.value.length > 0) {
                select.style.display = 'block';

                // Filtrar opciones
                const searchTerm = input.value.toLowerCase();
                Array.from(select.options).forEach(option => {
                    const nombreLocal = option.getAttribute('data-nombre').toLowerCase();
                    option.style.display = nombreLocal.includes(searchTerm) ? 'block' : 'none';
                });
            } else {
                select.style.display = 'none';
                hiddenInput.value = '';
            }
        }

        document.getElementById('clientes_select').addEventListener('click', function (e) {
            const selectedOption = e.target;
            if (selectedOption.tagName === 'OPTION') {
                document.getElementById('cliente_search').value = selectedOption.getAttribute('data-nombre');
                document.getElementById('cliente_id').value = selectedOption.value;
                this.style.display = 'none';
            }
        });
    </script>

</body>

</html>