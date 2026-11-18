@extends('layouts.marketplace')

@section('title', 'Editar producto')

@section('content')

<div class="productos-container">

    <div class="productos-header">
        <div>
            <span class="productos-etiqueta">PANEL DEL ARTESANO</span>
            <h1>Editar producto</h1>
            <p>Modifica la información de tu producto artesanal</p>
        </div>
    </div>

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
                <h2>Información del producto</h2>
                <p>Actualiza los datos que necesites</p>
            </div>
        </div>

        <form method="POST" action="{{ route('artesano.productos.update', $producto->id) }}">
            @csrf
            @method('PUT')

            <div class="producto-form-grid">

                <div class="producto-field">
                    <label>Nombre del producto</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
                </div>

                <div class="producto-field">
                    <label>Categoría</label>
                    <input type="text" name="categoria" value="{{ old('categoria', $producto->categoria) }}" required>
                </div>

                <div class="producto-field">
                    <label>Precio (S/)</label>
                    <input type="number" name="precio" value="{{ old('precio', $producto->precio) }}" min="0.01" step="0.01" required>
                </div>

                <div class="producto-field producto-field-full">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="4" required>{{ old('descripcion', $producto->descripcion) }}</textarea>
                </div>

            </div>

            <div class="producto-form-footer">
                <button type="submit" class="producto-btn">Guardar cambios</button>
                <a href="{{ route('artesano.productos.index') }}" class="producto-btn">Cancelar</a>
            </div>
        </form>
    </div>

</div>

@endsection
