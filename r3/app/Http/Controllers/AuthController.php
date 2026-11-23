<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Este controlador gestiona l'autenticació (R3M5): entrar i eixir de l'aplicació.
// Usa el "guard" de sessió de Laravel: guarda l'usuari a la sessió del navegador.

class AuthController extends Controller
{
    // Mostra el formulari de login. Correspon a: GET /login
    public function showLogin()
    {
        // 'auth.login' = resources/views/auth/login.blade.php (el punt és la carpeta)
        return view('auth.login');
    }

    // Processa el formulari de login. Correspon a: POST /login
    public function login(Request $request)
    {
        // Validem que arriben els dos camps i que l'email té format correcte
        $credencials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt() busca l'usuari per email i compara la contrasenya amb el hash.
        // Si coincideix, deixa l'usuari autenticat a la sessió i retorna true.
        if (Auth::attempt($credencials)) {
            // regenerate() canvia l'id de sessió: evita atacs de "session fixation"
            $request->session()->regenerate();

            return redirect('/historial-demo');
        }

        // Si falla: tornem al formulari amb un error i només recordem l'email
        // (mai la contrasenya, per seguretat)
        return back()
            ->withErrors(['email' => 'Credencials incorrectes.'])
            ->onlyInput('email');
    }

    // Tanca la sessió. Correspon a: POST /logout
    public function logout(Request $request)
    {
        // Traiem l'usuari autenticat
        Auth::logout();

        // invalidate() esborra totes les dades de la sessió actual
        $request->session()->invalidate();

        // regenerateToken() crea un token CSRF nou (el vell ja no val)
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
