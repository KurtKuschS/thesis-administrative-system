<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
    <!-- Enlace al CSS con Vite -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Recuperar Contraseña</h1>
            
            <!-- Mensaje de información -->
            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                {{ __('¿Olvidaste tu contraseña? No hay problema. Déjanos tu correo y te enviaremos un enlace para restablecerla.') }}
            </div>

            <!-- Formulario de recuperación de contraseña -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <input type="email" placeholder="Correo Electrónico" name="email" required autofocus value="{{ old('email') }}">
                <button type="submit">
                    <span>Enviar Enlace</span> <i class="fas fa-envelope"></i>
                </button>
            </form>

            <!-- Separador -->
            <hr>

            <!-- Opción de regreso al login -->
            <a href="{{ url('/') }}" class="register-button">Volver al Inicio</a>
        </div>
    </div>

    <!-- SweetAlert2: Confirmación -->
    @if (session('status'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Correo Enviado!',
                text: '{{ session('status') }}',
                confirmButtonText: 'Aceptar'
            });
        </script>
    @endif
</body>
</html>
