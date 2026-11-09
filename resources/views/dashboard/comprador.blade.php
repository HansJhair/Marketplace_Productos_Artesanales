@extends('layouts.marketplace')

@section('title', 'Panel de Comprador')

@section('content')

<h1 class="page-title">Panel de Comprador</h1>
<p class="page-description">Explora productos elaborados por artesanos locales</p>

<div class="panel">
    <h2>Solicitar producto</h2>

    <form method="POST" action="{{ route('comprador.solicitudes.guardar') }}">
        @csrf

        <div class="form-group">
            <label>Producto de interés</label>
            <input type="text" name="producto" value="{{ old('producto') }}">
        </div>

        <div class="form-group">
            <label>Cantidad</label>
            <input type="number" name="cantidad" min="1" value="{{ old('cantidad') }}">
        </div>

        <div class="form-group">
            <label>Mensaje adicional</label>
            <textarea name="mensaje">{{ old('mensaje') }}</textarea>
        </div>

        @if($errors->any())
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <button class="btn" type="submit">Validar solicitud</button>
    </form>
</div>

<div class="panel">
    <h2>Catálogo de productos de ejemplo</h2>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Artesano</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto['nombre'] }}</td>
                    <td>{{ $producto['artesano'] }}</td>
                    <td>S/ {{ number_format($producto['precio'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection