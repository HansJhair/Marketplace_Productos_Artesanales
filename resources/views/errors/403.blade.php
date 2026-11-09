@extends('layouts.marketplace')

@section('title', 'Acceso denegado')

@section('content')

<div class="panel access-denied">
    <h1>403 - Acceso denegado</h1>

    <h2>No tienes permiso para acceder a esta sección</h2>

    <p>
        Tu tipo de usuario no cuenta con los permisos necesarios
        para ingresar a esta página.
    </p>

    <a href="{{ route('dashboard') }}" class="btn">
        Volver a mi panel
    </a>
</div>

@endsection