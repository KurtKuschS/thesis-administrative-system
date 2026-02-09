<nav class="navbar">
  <div class="navbar-container">
    <!-- Logo y nombre -->
    <div class="navbar-brand">
      <span class="brand-name">Menú</span>
    </div>

    <!-- Menú principal -->
    <ul class="navbar-menu">
      <li><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i><span>Inicio</span></a></li>
      <li><a href="{{ route('productos.index') }}"><i class="fas fa-box"></i><span>Productos</span></a></li>
      <li><a href="{{ route('categorias.index') }}"><i class="fas fa-list"></i><span>Categorías</span></a></li>
      <li><a href="{{ route('marcas.index') }}"><i class="fas fa-tags"></i><span>Marcas</span></a></li>
      <li><a href="{{ route('clientes.index') }}"><i class="fas fa-users"></i><span>Clientes</span></a></li>
      <li><a href="{{ route('pedidos.index') }}"><i class="fas fa-shopping-cart"></i><span>Pedidos</span></a></li>
      <!-- Menú desplegable -->
      <li class="dropdown">
        <a href="#"><i class="fas fa-ellipsis-h"></i><span>Más</span></a>
        <ul class="dropdown-menu">
          <li><a href="{{ route('proveedores.index') }}"><i class="fas fa-truck"></i> Proveedores</a></li>
          <li><a href="{{ route('reportes.index') }}"><i class="fas fa-chart-line"></i> Reportes</a></li>
          <li><a href="{{ route('entradas.index') }}"><i class="fas fa-arrow-down"></i> Entradas</a></li>
          <li><a href="{{ route('historial.index') }}"><i class="fas fa-history"></i> Logs</a></li>
        </ul>
      </li>
    </ul>

    <!-- Botón móvil -->
    <button class="navbar-toggle" aria-label="Menú">
      <i class="fas fa-bars"></i>
    </button>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbarToggle = document.querySelector('.navbar-toggle');
        const navbarMenu = document.querySelector('.navbar-menu');
        
        if(navbarToggle && navbarMenu) {
            navbarToggle.addEventListener('click', function() {
                navbarMenu.classList.toggle('active');
                this.setAttribute('aria-expanded', navbarMenu.classList.contains('active'));
            });
            
            // Cerrar menú al hacer clic en un enlace (solo móvil)
            document.querySelectorAll('.navbar-menu a:not(.dropdown > a)').forEach(link => {
                link.addEventListener('click', function() {
                    if(window.innerWidth <= 992) {
                        navbarMenu.classList.remove('active');
                        navbarToggle.setAttribute('aria-expanded', 'false');
                    }
                });
            });
            
            // Manejar dropdowns en móvil
            document.querySelectorAll('.dropdown > a').forEach(link => {
                link.addEventListener('click', function(e) {
                    if(window.innerWidth <= 992) {
                        e.preventDefault();
                        const menu = this.nextElementSibling;
                        menu.classList.toggle('active');
                    }
                });
            });
        }
    });
    </script>
</nav>