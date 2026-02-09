<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <!-- Enlace al CSS con Vite -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <!-- Logo -->
            <div class="login-logo">
                <i class="fas fa-paw"></i>
            </div>

            <!-- Título -->
            <h1>Iniciar Sesión</h1>

            <!-- Formulario de inicio de sesión -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <!-- Campo de correo electrónico -->
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" placeholder="Correo Electrónico" name="email" required value="{{ old('email') }}">
                </div>

                <!-- Campo de contraseña -->
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Contraseña" name="password" required>
                </div>

                <!-- Botón de inicio de sesión -->
                <button type="submit">
                    <span>Ingresar</span> <i class="fas fa-arrow-right"></i>
                </button>

                <!-- Enlace de "Olvidé mi contraseña" -->
                <a href="{{ route('password.request') }}" class="forgot-password">¿Olvidaste tu contraseña?</a>
            </form>

            <!-- Separador -->
            <hr>

            <!-- Opción de registro -->
            <p>¿No tienes una cuenta?</p>
            <a href="{{ route('register') }}" class="register-button" style="background-color: var(--accent-color); color: white; padding: 0.5rem 1rem; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 1rem;">
                Regístrate
            </a>
        </div>
    </div>

    <!-- SweetAlert2: Mostrar errores -->
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error de Inicio de Sesión',
                text: '{{ $errors->first() }}',
                confirmButtonText: 'Aceptar'
            });
        </script>
    @endif
</body>
</html>