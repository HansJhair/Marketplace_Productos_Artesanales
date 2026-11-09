<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Marketplace Artesanal')</title>
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
</head>
<body>

    <header class="header">
        <div class="container header-content">
            <a href="/" class="logo">Marketplace Artesanal</a>

            <nav class="nav">
                @guest
                    <a href="/">Inicio</a>
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    <a href="{{ route('register') }}">Registrarse</a>
                @endguest

                @auth
                    @if(auth()->user()->rol === 'administrador')
                        <a href="{{ route('admin.dashboard') }}">Panel</a>
                        <a href="{{ route('admin.dashboard') }}">Usuarios</a>
                    @elseif(auth()->user()->rol === 'artesano')
                        <a href="{{ route('artesano.dashboard') }}">Panel</a>
                        <a href="{{ route('artesano.dashboard') }}">Mis productos</a>
                    @elseif(auth()->user()->rol === 'comprador')
                        <a href="{{ route('comprador.dashboard') }}">Panel</a>
                        <a href="{{ route('comprador.dashboard') }}">Catálogo</a>
                    @endif

                    <span class="user-name">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">Cerrar sesión</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container main-content">
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <p>Marketplace de Productos Artesanales</p>
        <p>Promoviendo el talento y la cultura artesanal</p>
    </footer>

</body>
</html>