@extends('layouts.marketplace')

@section('title', 'Editar usuario')

@section('content')

<div class="productos-container">

    <div class="productos-header">
        <div>
            <span class="productos-etiqueta">PANEL DE ADMINISTRACIÓN</span>
            <h1>Editar usuario</h1>
            <p>Actualiza la información de la cuenta seleccionada</p>
        </div>
    </div>

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="producto-card">
        <div class="producto-card-header">
            <div>
                <h2>Información del usuario</h2>
                <p>Modifica los datos necesarios</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.usuarios.actualizar', $usuario->id) }}">
            @csrf
            @method('PUT')

            <div class="producto-form-grid">

                <div class="producto-field">
                    <label>Nombre completo</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $usuario->name) }}" required>
                </div>

                <div class="producto-field">
                    <label>Correo electrónico</label>
                    <input type="email" name="correo" value="{{ old('correo', $usuario->email) }}" required>
                </div>

                <div class="producto-field">
                    <label>Tipo de usuario</label>
                    <select name="rol" required>
                        <option value="administrador" {{ old('rol', $usuario->rol) === 'administrador' ? 'selected' : '' }}>Administrador</option>
                        <option value="artesano" {{ old('rol', $usuario->rol) === 'artesano' ? 'selected' : '' }}>Artesano</option>
                        <option value="comprador" {{ old('rol', $usuario->rol) === 'comprador' ? 'selected' : '' }}>Comprador</option>
                    </select>
                </div>

                <div class="producto-field">
                    <label>Nueva contraseña</label>
                    <input type="password" name="password" minlength="8" placeholder="Dejar vacío para conservar la actual">
                </div>

            </div>

            <div class="producto-form-footer">
                <button type="submit" class="producto-btn">Guardar cambios</button>
                <a href="{{ route('admin.dashboard') }}" class="producto-btn">Cancelar</a>
            </div>
        </form>
    </div>

</div>

@endsection
