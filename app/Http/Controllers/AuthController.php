<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Mostrar el formulario
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesar el login
    public function login(Request $request)
    {
        // Validamos que envíen datos
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|max:1024',
        ]);

        // Intentamos loguear buscando por "name" (usuario)
        if (Auth::attempt(['activo'=>true,'name' => $request->name, 'password' => $request->password])) {
            $request->session()->regenerate();
            \Illuminate\Support\Facades\DB::table('auditoria')->insert(['accion'=>'login','user_id'=>Auth::id(),'fecha'=>now()]);
            
            // Si tiene éxito, lo mandamos al index
            return redirect()->intended(route('index'));
        }

        // Si falla, lo devolvemos con error
        return back()->withErrors([
            'name' => 'El usuario o la contraseña son incorrectos.',
        ])->onlyInput('name');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        if (Auth::check()) {
            \Illuminate\Support\Facades\DB::table('auditoria')->insert(['accion'=>'logout','user_id'=>Auth::id(),'fecha'=>now()]);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

