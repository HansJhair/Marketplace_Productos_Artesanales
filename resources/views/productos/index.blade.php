@extends('layouts.marketplace')

@section('title', 'Mis productos')

@section('content')

<div class="productos-container">

    <div class="productos-header">
        <div>
            <span class="productos-etiqueta">PANEL DEL ARTESANO</span>
            <h1>Mis productos</h1>
            <p>Registra y administra tus productos artesanales</p>
        </div>
        <div class="productos-icono">✦</div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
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
                <h2>Registrar producto artesanal</h2>
                <p>Completa los datos para publicar un nuevo producto</p>
            </div>
            <span class="producto-card-icon">＋</span>
        </div>

        <form method="POST" action="{{ route('artesano.productos.store') }}">
            @csrf

            <div class="producto-form-grid">

                <div class="producto-field">
                    <label>Nombre del producto</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Cerámica artesanal" required>
                </div>

                <div class="producto-field">
                    <label>Categoría</label>
                    <input type="text" name="categoria" value="{{ old('categoria') }}" placeholder="Ej. Cerámica" required>
                </div>

                <div class="producto-field">
                    <label>Precio (S/)</label>
                    <input type="number" name="precio" value="{{ old('precio') }}" placeholder="0.00" min="0.01" step="0.01" required>
                </div>

                <div class="producto-field producto-field-full">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="4" placeholder="Describe las características de tu producto..." required>{{ old('descripcion') }}</textarea>
                </div>

            </div>

            <div class="producto-form-footer">
                <span>✦ Comparte el trabajo de tus manos</span>
                <button type="submit" class="producto-btn">Registrar producto</button>
            </div>
        </form>
    </div>

    <div class="producto-card">
        <div class="producto-card-header">
            <div>
                <h2>Productos registrados</h2>
                <p>Listado de tus productos artesanales</p>
            </div>
            <span class="producto-count">{{ $productos->count() }} productos</span>
        </div>

        <div class="productos-table-container">
            <table class="productos-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                        <tr>
                            <td><strong>{{ $producto->nombre }}</strong></td>
                            <td>{{ $producto->categoria }}</td>
                            <td class="producto-precio">S/ {{ number_format($producto->precio, 2) }}</td>
                            <td>{{ $producto->descripcion }}</td>
                            <td><span class="producto-estado">{{ $producto->estado }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="productos-vacio">Todavía no tienes productos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection