<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Editar Cliente</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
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
    <div class="dashboard-container">
    @extends('layouts.app')

        <section>
            <div class="form-container">
                <h1 class="form-title"><i class="fas fa-edit"></i> Editar Cliente</h1>

                <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Campo: Nombre Cliente -->
                    <div class="form-group">
                        <label for="nombre_cliente">Nombre Cliente</label>
                        <input type="text" id="nombre_cliente" name="nombre_cliente" value="{{ old('nombre_cliente', $cliente->nombre_cliente) }}" required>
                        @error('nombre_cliente')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Campo: Nombre Local -->
                    <div class="form-group">
                        <label for="nombre_local">Nombre Local</label>
                        <input type="text" id="nombre_local" name="nombre_local" value="{{ old('nombre_local', $cliente->nombre_local) }}">
                    </div>

                    <!-- Campo: RUT -->
                    <div class="form-group">
                        <label for="rut">RUT</label>
                        <input type="text" id="rut" name="rut" value="{{ old('rut', $cliente->rut) }}" required>
                    </div>

                    <!-- Campo: Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $cliente->email) }}" required>
                    </div>

                    <!-- Campo: Teléfono -->
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}">
                    </div>

                    <!-- Campo: Dirección -->
                    <div class="form-group">
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion) }}">
                    </div>

                    <!-- Campo: Estado -->
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select id="estado" name="estado" required>
                            <option value="1" {{ old('estado', $cliente->estado) ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ old('estado', $cliente->estado) ? '' : 'selected' }}>Inactivo</option>
                        </select>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Actualizar
                        </button>
                        <a href="{{ route('clientes.index') }}" class="btn-cancel">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</body>
</html>
