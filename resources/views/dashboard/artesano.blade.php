@extends('layouts.marketplace')

@section('title', 'Panel de Artesano')

@section('content')

<h1 class="page-title">Panel de Artesano</h1>
<p class="page-description">Gestiona y presenta tus productos artesanales</p>

<div class="panel">
    <h2>Registrar producto artesanal</h2>

    <form method="POST" action="{{ route('artesano.productos.store') }}">
        @csrf

        <div class="form-group">
            <label>Nombre del producto</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" required>
        </div>

        <div class="form-group">
            <label>Categoría</label>
            <input type="text" name="categoria" value="{{ old('categoria') }}" required>
        </div>

        <div class="form-group">
            <label>Precio (S/)</label>
            <input type="number" step="0.01" min="0.01" name="precio" value="{{ old('precio') }}" required>
        </div>

        <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion" required>{{ old('descripcion') }}</textarea>
        </div>

        @if($errors->any())
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <button class="btn" type="submit">Registrar producto</button>
    </form>
</div>

<div class="panel">
    <h2>Mis productos registrados</h2>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            @forelse($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria }}</td>
                    <td>S/ {{ number_format($producto->precio, 2) }}</td>
                    <td>{{ $producto->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Todavía no tienes productos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
