
@extends('layouts.marketplace')

@section('title', 'Panel de Comprador')

@section('content')

<h1 class="page-title">Panel de Comprador</h1>
<p class="page-description">Explora productos elaborados por artesanos locales</p>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <ul class="error-list">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<div class="panel">
    <h2>Solicitar producto</h2>

    <form method="POST" action="{{ route('comprador.solicitudes.guardar') }}">
        @csrf

        <div class="form-group">
            <label>Producto de interés</label>
            <select name="producto_id" required>
                <option value="">Selecciona un producto</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->id }}" {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                        {{ $producto->nombre }} - S/ {{ number_format($producto->precio, 2) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Cantidad</label>
            <input type="number" name="cantidad" min="1" value="{{ old('cantidad', 1) }}" required>
        </div>

        <div class="form-group">
            <label>Mensaje adicional</label>
            <textarea name="mensaje">{{ old('mensaje') }}</textarea>
        </div>

        <button class="btn" type="submit">Enviar solicitud</button>
    </form>
</div>

<div class="panel">
    <h2>Catálogo de productos artesanales</h2>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Artesano</th>
                <th>Precio</th>
                <th>Descripción</th>
            </tr>
        </thead>

        <tbody>
            @forelse($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria }}</td>
                    <td>{{ $producto->usuario->name ?? 'Artesano' }}</td>
                    <td>S/ {{ number_format($producto->precio, 2) }}</td>
                    <td>{{ $producto->descripcion }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Todavía no hay productos disponibles</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection