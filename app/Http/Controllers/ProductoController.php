<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::where('user_id', auth()->id())->get();

        return view('productos.index', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0.01',
            'descripcion' => 'required|string|max:500'
        ]);

        Producto::create([
            'user_id' => auth()->id(),
            'nombre' => $request->nombre,
            'categoria' => $request->categoria,
            'precio' => $request->precio,
            'descripcion' => $request->descripcion,
            'estado' => 'Disponible'
        ]);

        return back()->with('success', 'Producto registrado correctamente');
    }

    public function edit($id)
    {
        $producto = Producto::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::where('user_id', auth()->id())
            ->findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0.01',
            'descripcion' => 'required|string|max:500'
        ]);

        $producto->update([
            'nombre' => $request->nombre,
            'categoria' => $request->categoria,
            'precio' => $request->precio,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->route('artesano.productos.index')
            ->with('success', 'Producto actualizado correctamente');
    }

    public function destroy($id)
    {
        $producto = Producto::where('user_id', auth()->id())
            ->findOrFail($id);

        if ($producto->solicitudes()->exists()) {
            return back()->with(
                'error',
                'No puedes eliminar este producto porque tiene solicitudes registradas'
            );
        }

        $producto->delete();

        return back()->with('success', 'Producto eliminado correctamente');
    }
}