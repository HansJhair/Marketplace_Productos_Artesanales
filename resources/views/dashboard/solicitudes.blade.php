@extends('layouts.marketplace')

@section('title', 'Mis solicitudes')

@section('content')

<h1 class="page-title">Mis solicitudes</h1>
<p class="page-description">Consulta el estado de tus solicitudes de productos artesanales</p>

<div class="panel">
    <h2>Historial de solicitudes</h2>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            @forelse($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->producto->nombre }}</td>
                    <td>{{ $solicitud->producto->categoria }}</td>
                    <td>{{ $solicitud->cantidad }}</td>
                    <td>S/ {{ number_format($solicitud->producto->precio, 2) }}</td>
                    <td>S/ {{ number_format($solicitud->producto->precio * $solicitud->cantidad, 2) }}</td>
                    <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                    <td>{{ $solicitud->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Todavía no tienes solicitudes registradas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
