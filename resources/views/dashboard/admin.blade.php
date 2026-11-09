@extends('layouts.marketplace')

@section('title', 'Panel de Administrador')

@section('content')

<h1 class="page-title">Panel de Administrador</h1>
<p class="page-description">Administración general del Marketplace de Productos Artesanales</p>

<div class="panel">
    <h2>Registrar usuario</h2>

    <form method="POST" action="{{ route('admin.usuarios.guardar') }}">
        @csrf

        <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}">
        </div>

        <div class="form-group">
            <label>Correo electrónico</label>
            <input type="email" name="correo" value="{{ old('correo') }}">
        </div>

        <div class="form-group">
            <label>Tipo de usuario</label>
            <select name="rol">
                <option value="">Seleccionar rol</option>
                <option value="administrador">Administrador</option>
                <option value="artesano">Artesano</option>
                <option value="comprador">Comprador</option>
            </select>
        </div>

        @if($errors->any())
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <button class="btn" type="submit">Validar usuario</button>
    </form>
</div>

<div class="panel">
    <h2>Usuarios registrados de ejemplo</h2>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo electrónico</th>
                <th>Rol</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario['nombre'] }}</td>
                    <td>{{ $usuario['correo'] }}</td>
                    <td>{{ $usuario['rol'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection