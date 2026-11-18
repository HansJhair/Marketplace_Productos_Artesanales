<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Producto;
use App\Models\Solicitud;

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
        $usuarios = User::latest()->get();

        return view('dashboard.admin', compact('usuarios'));
    }

    public function artesano()
    {
        $productos = Producto::where('user_id', auth()->id())->get();

        return view('dashboard.artesano', compact('productos'));
    }

    public function comprador()
    {
        $productos = Producto::with('usuario')
            ->where('estado', 'Disponible')
            ->get();

        return view('dashboard.comprador', compact('productos'));
    }

    public function guardarAdmin(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'rol' => 'required|in:administrador,artesano,comprador'
        ]);

        User::create([
            'name' => $request->nombre,
            'email' => $request->correo,
            'password' => $request->password,
            'rol' => $request->rol
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Usuario registrado correctamente');
    }

    public function editarAdmin($id)
    {
        $usuario = User::findOrFail($id);

        return view('dashboard.editar-usuario', compact('usuario'));
    }

    public function actualizarAdmin(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:users,email,' . $usuario->id,
            'rol' => 'required|in:administrador,artesano,comprador',
            'password' => 'nullable|string|min:8'
        ]);

        if ($usuario->id === auth()->id() && $request->rol !== 'administrador') {
            return back()->with('error', 'No puedes cambiar tu propio rol de administrador');
        }

        $usuario->name = $request->nombre;
        $usuario->email = $request->correo;
        $usuario->rol = $request->rol;

        if ($request->filled('password')) {
            $usuario->password = $request->password;
        }

        $usuario->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Usuario actualizado correctamente');
    }

    public function eliminarAdmin($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta');
        }

        if ($usuario->productos()->exists() || $usuario->solicitudes()->exists()) {
            return back()->with('error', 'No puedes eliminar este usuario porque tiene productos o solicitudes registradas');
        }

        $usuario->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Usuario eliminado correctamente');
    }

    public function guardarSolicitud(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'mensaje' => 'nullable|string|max:300'
        ]);

        Solicitud::create([
            'user_id' => auth()->id(),
            'producto_id' => $request->producto_id,
            'cantidad' => $request->cantidad,
            'mensaje' => $request->mensaje,
            'estado' => 'Pendiente'
        ]);

        return back()->with('success', 'Solicitud enviada correctamente');
    }

    public function misSolicitudes()
    {
        $solicitudes = Solicitud::with('producto')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard.solicitudes', compact('solicitudes'));
    }

    public function solicitudesArtesano()
    {
        $solicitudes = Solicitud::with(['producto', 'usuario'])
            ->whereHas('producto', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('dashboard.solicitudes-artesano', compact('solicitudes'));
    }

    public function actualizarEstadoSolicitud(Request $request, $id)
    {
        $solicitud = Solicitud::whereHas('producto', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        $request->validate([
            'estado' => 'required|in:Aceptada,Rechazada'
        ]);

        if ($solicitud->estado !== 'Pendiente') {
            return back()->with('error', 'Esta solicitud ya fue atendida');
        }

        $solicitud->update([
            'estado' => $request->estado
        ]);

        return back()->with('success', 'Estado de la solicitud actualizado correctamente');
    }
}
