@extends('layouts.marketplace')

@section('title', 'Panel de Administrador')

@section('content')

<div class="productos-container">

    <div class="productos-header">
        <div>
            <span class="productos-etiqueta">PANEL DE ADMINISTRACIÓN</span>
            <h1>Administración de usuarios</h1>
            <p>Gestiona las cuentas del Marketplace de Productos Artesanales</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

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
                <h2>Registrar usuario</h2>
                <p>Completa los datos para crear una nueva cuenta</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.usuarios.guardar') }}">
            @csrf

            <div class="producto-form-grid">

                <div class="producto-field">
                    <label>Nombre completo</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" maxlength="255" required>
                </div>

                <div class="producto-field">
                    <label>Correo electrónico</label>
                    <input type="email" name="correo" value="{{ old('correo') }}" required>
                </div>

                <div class="producto-field">
                    <label>Contraseña inicial</label>
                    <input type="password" name="password" minlength="8" required>
                </div>

                <div class="producto-field">
                    <label>Tipo de usuario</label>
                    <select name="rol" required>
                        <option value="">Seleccionar rol</option>
                        <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>Administrador</option>
                        <option value="artesano" {{ old('rol') == 'artesano' ? 'selected' : '' }}>Artesano</option>
                        <option value="comprador" {{ old('rol') == 'comprador' ? 'selected' : '' }}>Comprador</option>
                    </select>
                </div>

            </div>

            <div class="producto-form-footer">
                <button type="submit" class="producto-btn">Registrar usuario</button>
            </div>
        </form>
    </div>

    <div class="producto-card">
        <div class="producto-card-header">
            <div>
                <h2>Usuarios registrados</h2>
                <p>Listado de cuentas almacenadas en la base de datos</p>
            </div>
            <span class="producto-count">{{ $usuarios->count() }} usuarios</span>
        </div>

        <div class="productos-table-container">
            <table class="productos-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Rol</th>
                        <th>Fecha de registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td><strong>{{ $usuario->name }}</strong></td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ ucfirst($usuario->rol) }}</td>
                            <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="producto-form-footer">
                                    <a href="{{ route('admin.usuarios.editar', $usuario->id) }}" class="producto-btn">
                                        Editar
                                    </a>

                                    @if($usuario->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.usuarios.eliminar', $usuario->id) }}" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="producto-btn">Eliminar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="productos-vacio">No hay usuarios registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
