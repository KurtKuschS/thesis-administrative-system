<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registrar Entrada</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .dashboard-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            font-size: 1.8rem;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }

        input, select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            transition: border-color 0.3s ease;
        }

        input:focus, select:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
            flex: 1;
        }

        .btn-primary:hover {
            background-color: var(--primary-color);
        }

        .btn-cancel {
            background-color: #f8f9fa;
            color: var(--primary-color);
            border: 2px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            flex: 1;
        }

        .btn-cancel:hover {
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        @media (max-width: 768px) {
            .form-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
@extends('layouts.app')

<main class="dashboard-container">
    <section>
        <div class="form-container">
            <h1 class="form-title"><i class="fas fa-plus-circle"></i> Registrar Nueva Entrada</h1>

            <form action="{{ route('entradas.store') }}" method="POST" id="entradaForm">
                @csrf

                <!-- Marca -->
                <div class="form-group">
                    <label for="marca_id">Marca</label>
                    <select id="marca_id" name="marca_id" required>
                        <option value="">Seleccione una marca</option>
                        @foreach ($marcas as $marca)
                            <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Producto -->
                <div class="form-group">
                    <label for="producto_id">Producto</label>
                    <select id="producto_id" name="producto_id" required>
                        <option value="">Seleccione un producto</option>
                        @foreach ($productos as $producto)
                            <option value="{{ $producto->id }}" data-marca="{{ $producto->marca_id }}">
                                {{ $producto->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Proveedor -->
                <div class="form-group">
                    <label for="proveedor_id">Proveedor</label>
                    <select id="proveedor_id" name="proveedor_id" required>
                        <option value="">Seleccione un proveedor</option>
                        @foreach ($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Cantidad -->
                <div class="form-group">
                    <label for="cantidad">Cantidad</label>
                    <input type="number" id="cantidad" name="cantidad" min="1" required>
                </div>

                <!-- Precio de Compra -->
                <div class="form-group">
                    <label for="precio_compra">Precio de Compra</label>
                    <input type="text" id="precio_compra" name="precio_compra" required>
                </div>

                <!-- Fecha -->
                <div class="form-group">
                    <label for="fecha_entrada">Fecha</label>
                    <input type="date" id="fecha_entrada" name="fecha_entrada" required>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar</button>
                    <a href="{{ route('entradas.index') }}" class="btn-cancel"><i class="fas fa-times"></i> Cancelar</a>
                </div>
            </form>
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const marcaSelect = document.getElementById('marca_id');
        const productoSelect = document.getElementById('producto_id');

        // Filtrar productos según la marca seleccionada
        marcaSelect.addEventListener('change', function () {
            const selectedMarca = this.value;
            const productos = productoSelect.querySelectorAll('option');

            productos.forEach(producto => {
                if (producto.dataset.marca === selectedMarca || producto.value === '') {
                    producto.style.display = 'block';
                } else {
                    producto.style.display = 'none';
                }
            });

            // Resetear el valor del producto cuando se cambia de marca
            productoSelect.value = '';
        });
    });
</script>
</body>
</html>
