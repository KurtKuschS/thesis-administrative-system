<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse</title>
    <!-- Enlace al CSS con Vite -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Registrarse</h1>

            <!-- Formulario de registro -->
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="text" placeholder="Nombre" name="name" required value="{{ old('name') }}">
                <input type="email" placeholder="Correo Electrónico" name="email" required value="{{ old('email') }}">
                <input type="password" placeholder="Contraseña" name="password" required>
                <input type="password" placeholder="Confirmar Contraseña" name="password_confirmation" required>
                <button type="submit">
                    <span>Registrarme</span> <i class="fas fa-user-plus"></i>
                </button>
            </form>

            <!-- Separador -->
            <hr>

            <!-- Opción de inicio de sesión -->
            <p>¿Ya tienes una cuenta?</p>
            <a href="{{ url('/') }}" class="register-button">Iniciar Sesión</a>
        </div>
    </div>

    <!-- SweetAlert2: Mostrar errores -->
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error en el Registro',
                text: '{{ $errors->first('email') ?? "Hubo un problema con el registro. Verifica los datos ingresados." }}',
                confirmButtonText: 'Aceptar'
            });
        </script>
    @endif
</body>
</html>
