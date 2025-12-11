<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // Si ya está autenticado, redirigir al dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $email = $credentials['email'];

        // Validación adicional: verificar si el usuario existe y está activo
        $user = Usuario::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'Credenciales incorrectas.')->withInput();
        }

        // Verificar estado del usuario (de tus compañeros)
        if ($user->estado !== 'activo') {
            return back()->with('error', 'Tu cuenta está inactiva. Contacta al administrador.')->withInput();
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Credenciales incorrectas.')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}