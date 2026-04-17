<?php

namespace App\Http\Controllers;

use App\Mail\PromoNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email|max:255',
            'edad'     => 'required|integer|min:18|max:99',
            'puesto'   => 'required|string|max:255',
            'turno'    => 'required|string|max:255',
            'role'     => 'required|in:gerente,mostrador',
            'password' => 'required|min:6|max:255',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'edad'     => $request->edad,
            'puesto'   => $request->puesto,
            'turno'    => $request->turno,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(string $id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, string $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $usuario->id . '|max:255',
            'edad'   => 'required|integer|min:18|max:99',
            'puesto' => 'required|string|max:255',
            'turno'  => 'required|string|max:255',
            'role'   => 'required|in:gerente,mostrador',
        ]);

        $usuario->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'edad'   => $request->edad,
            'puesto' => $request->puesto,
            'turno'  => $request->turno,
            'role'   => $request->role,
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        if (auth()->id() == $id) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }

        User::findOrFail($id)->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }

    /**
     * Enviar correo de aviso/promo al usuario (solo gerente)
     */
    public function enviarCorreo(Request $request, string $id)
    {
        $request->validate([
            'mensaje' => 'required|string|max:1000',
        ]);

        $usuario = User::findOrFail($id);

        try {
            Mail::to($usuario->email)->send(new PromoNotification($usuario, $request->mensaje));

            return redirect()->route('usuarios.index')
                ->with('success', "✅ Correo enviado a {$usuario->name} ({$usuario->email}) correctamente.");
        } catch (\Exception $e) {
            return redirect()->route('usuarios.index')
                ->with('error', 'Error al enviar el correo: ' . $e->getMessage());
        }
    }
}
