<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard</title>
    
    <!-- Carga de estilos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    @extends('layouts.app')

    @section('content')
    <!-- Sección Principal del Dashboard -->
    <main class="dashboard-container">
        <!-- Mensaje de Bienvenida -->
        <section class="welcome-card">
            <h1><i class="fas fa-warehouse"></i> Bienvenido al Sistema de Gestión</h1>
        </section>

        <!-- Resumen de Datos -->
        <section class="summary-card">
            <h3><i class="fas fa-box"></i> Productos</h3>
            <p>{{ $totalProductos }}</p>
        </section>
        <section class="summary-card">
            <h3><i class="fas fa-list"></i> Categorías</h3>
            <p>{{ $totalCategorias }}</p>
        </section>
        <section class="summary-card">
            <h3><i class="fas fa-dollar-sign"></i> Ventas ({{ \Carbon\Carbon::now()->translatedFormat('F') }})</h3>
            <p>${{ number_format($ventasMes, 2) }}</p>
        </section>
        <section class="summary-card">
            <h3><i class="fas fa-users"></i> Clientes Activos</h3>
            <p>{{ $clientesActivos }}</p>
        </section>
        <section class="summary-card">
            <h3><i class="fas fa-user-slash"></i> Clientes Inactivos</h3>
            <p>{{ $clientesInactivos }}</p>
        </section>

        <!-- Accesos Rápidos -->
        <div class="button-group">
            <button class="btn-action" onclick="window.location.href='{{ route('categorias.create') }}'">
                <i class="fas fa-plus-circle"></i> Crear Categoría
            </button>
            <button class="btn-action" onclick="window.location.href='{{ route('productos.create') }}'">
                <i class="fas fa-plus-circle"></i> Crear Producto
            </button>
        </div>

        <!-- Notificaciones -->
        <section class="notifications">
            <h3><i class="fas fa-bell"></i> Notificaciones</h3>
            @if($notificaciones->count() > 0)
                <ul>
                    @foreach($notificaciones as $notificacion)
                        <li>{{ $notificacion->mensaje }}</li>
                    @endforeach
                </ul>
            @else
                <p>No hay notificaciones nuevas.</p>
            @endif
        </section>
    </main>
    @endsection

</body>
</html>