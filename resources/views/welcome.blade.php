 @extends('layouts.marketplace')

@section('title', 'Bienvenido | Marketplace Artesanal')

@section('content')

<section class="hero">
    <div class="hero-content">
        <span class="hero-label">Cultura, tradición y creatividad</span>

        <h1>Descubre el talento de nuestros artesanos</h1>

        <p>
            Encuentra productos artesanales únicos, conoce a sus creadores
            y apoya el trabajo de los productores locales.
        </p>

        <div class="hero-actions">
            <a href="{{ route('login') }}" class="btn">Iniciar sesión</a>
            <a href="{{ route('register') }}" class="btn btn-secondary">Crear una cuenta</a>
        </div>
    </div>
</section>

<section class="welcome-section">
    <h2>¿Qué encontrarás en nuestro marketplace?</h2>

    <div class="welcome-grid">
        <div class="welcome-card">
            <h3>Productos únicos</h3>
            <p>Descubre artículos elaborados con creatividad y dedicación.</p>
        </div>

        <div class="welcome-card">
            <h3>Artesanos locales</h3>
            <p>Conoce el trabajo de personas que conservan nuestras tradiciones.</p>
        </div>

        <div class="welcome-card">
            <h3>Compra responsable</h3>
            <p>Apoya el talento artesanal y contribuye al desarrollo local.</p>
        </div>
    </div>
</section>

@endsection