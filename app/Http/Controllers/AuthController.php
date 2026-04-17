<?php

namespace App\Http\Controllers;

use App\Events\UserLoggedIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Disparar evento → Listener envía correo de notificación
            try {
                event(new UserLoggedIn(Auth::user()));
            } catch (\Exception $e) {
                // No bloquear el login si falla el correo
                \Log::error('Error enviando correo de login: ' . $e->getMessage());
            }

            return redirect()->intended('/medicamentos');
        }

        return back()->withErrors([
            'email' => 'Las credenciales no son correctas.',
        ])->withInput();
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email', 'max:255'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role'     => 'mostrador',
            'edad'     => 18,
            'puesto'   => 'Personal',
            'turno'    => 'Matutino',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        try {
            event(new UserLoggedIn($user));
        } catch (\Exception $e) {
            \Log::error('Error enviando correo de registro: ' . $e->getMessage());
        }

        return redirect('/medicamentos')->with('success', '¡Bienvenido ' . $user->name . '! Tu cuenta fue creada exitosamente.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
