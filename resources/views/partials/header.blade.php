<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-badge" aria-hidden="true">+</span>
            <span class="brand-text">
                <strong>API Sanitaria</strong>
                <small>Portal de Gestión Clínica</small>
            </span>
        </a>

        <nav class="header-nav" aria-label="Navegación de usuario">
            @if (! session('token'))
                <a href="{{ route('login') }}" class="btn btn-outline">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Crear cuenta</a>
            @else
                <span class="user-greeting">Hola, {{ session('name') }}</span>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="btn btn-danger">Cerrar sesión</button>
                </form>
            @endif
        </nav>
    </div>
</header>
