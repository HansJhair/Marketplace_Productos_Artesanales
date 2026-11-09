<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $rol = auth()->user()->rol;

        if ($rol === 'administrador') {
            return redirect()->route('admin.dashboard');
        }

        if ($rol === 'artesano') {
            return redirect()->route('artesano.dashboard');
        }

        return redirect()->route('comprador.dashboard');
    }

    public function admin()
    {
        $usuarios = [
            ['nombre' => 'Administrador', 'correo' => 'admin@marketplace.com', 'rol' => 'Administrador'],
            ['nombre' => 'Artesano', 'correo' => 'artesano@marketplace.com', 'rol' => 'Artesano'],
            ['nombre' => 'Comprador', 'correo' => 'comprador@marketplace.com', 'rol' => 'Comprador']
        ];

        return view('dashboard.admin', compact('usuarios'));
    }

    public function artesano()
    {
        $productos = [
            ['nombre' => 'Cerámica decorativa', 'categoria' => 'Cerámica', 'precio' => 45.00, 'estado' => 'Disponible'],
            ['nombre' => 'Tejido artesanal', 'categoria' => 'Textiles', 'precio' => 60.00, 'estado' => 'Disponible'],
            ['nombre' => 'Canasta tradicional', 'categoria' => 'Fibra natural', 'precio' => 35.00, 'estado' => 'En revisión']
        ];

        return view('dashboard.artesano', compact('productos'));
    }

    public function comprador()
    {
        $productos = [
            ['nombre' => 'Cerámica decorativa', 'artesano' => 'Artesano local', 'precio' => 45.00],
            ['nombre' => 'Tejido artesanal', 'artesano' => 'Artesano local', 'precio' => 60.00],
            ['nombre' => 'Canasta tradicional', 'artesano' => 'Artesano local', 'precio' => 35.00]
        ];

        return view('dashboard.comprador', compact('productos'));
    }

    public function guardarAdmin(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email',
            'rol' => 'required|in:administrador,artesano,comprador'
        ]);

        return back()->with('success', 'Datos del usuario validados correctamente. Esta versión de prueba no guarda información.');
    }

    public function guardarProducto(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0.01',
            'descripcion' => 'required|string|max:500'
        ]);

        return back()->with('success', 'Datos del producto validados correctamente. Esta versión de prueba no guarda información.');
    }

    public function guardarSolicitud(Request $request)
    {
        $request->validate([
            'producto' => 'required|string|max:100',
            'cantidad' => 'required|integer|min:1',
            'mensaje' => 'nullable|string|max:300'
        ]);

        return back()->with('success', 'Solicitud validada correctamente. Esta versión de prueba no guarda información.');
    }
}