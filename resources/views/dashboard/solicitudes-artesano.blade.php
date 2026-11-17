@extends('layouts.marketplace')

@section('title', 'Solicitudes recibidas')

@section('content')

<div class="productos-container">

    <div class="productos-header">
        <div>
            <span class="productos-etiqueta">PANEL DEL ARTESANO</span>
            <h1>Solicitudes recibidas</h1>
            <p>Administra las solicitudes de tus productos artesanales</p>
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

    <div class="producto-card">
        <div class="producto-card-header">
            <div>
                <h2>Historial de solicitudes</h2>
                <p>Solicitudes realizadas por los compradores</p>
            </div>
            <span class="producto-count">{{ $solicitudes->count() }} solicitudes</span>
        </div>

        <div class="productos-table-container">
            <table class="productos-table">
                <thead>
                    <tr>
                        <th>Comprador</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($solicitudes as $solicitud)
                        <tr>
                            <td>{{ $solicitud->usuario->name }}</td>
                            <td>{{ $solicitud->producto->nombre }}</td>
                            <td>{{ $solicitud->cantidad }}</td>
                            <td>{{ $solicitud->mensaje ?? 'Sin mensaje' }}</td>
                            <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                            <td>{{ $solicitud->estado }}</td>
                            <td>
                                @if($solicitud->estado === 'Pendiente')
                                    <div class="producto-form-footer">
                                        <form method="POST" action="{{ route('artesano.solicitudes.update', $solicitud->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="estado" value="Aceptada">
                                            <button type="submit" class="producto-btn">Aceptar</button>
                                        </form>

                                        <form method="POST" action="{{ route('artesano.solicitudes.update', $solicitud->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="estado" value="Rechazada">
                                            <button type="submit" class="producto-btn">Rechazar</button>
                                        </form>
                                    </div>
                                @else
                                    <span>{{ $solicitud->estado }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="productos-vacio">
                                Todavía no tienes solicitudes recibidas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection