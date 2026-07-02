<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ── GET ───────────────────────────────────────────────

    public function getFormLoginUser()
    {
        return view('login');
    }

    public function getFormRegisterUser()
    {
        return view('registe');
    }

    // ── POST ──────────────────────────────────────────────

   public function loginUser(Request $request)
{
    $credenciales = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credenciales)) {
        $request->session()->regenerate();

        
if (auth()->user()->hasRole('admin')) {
    return redirect()->route('admin.bienvenida');
}

        return redirect()->route('inicio');
    }

    return back()->withErrors([
        'email' => 'Correo o contraseña incorrectos.',
    ]);
}

    public function registerUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $user->assignRole('usuario');

        Auth::login($user);

        return redirect()->route('inicio');
    }

    public function logoutUser()
    {
        Auth::logout();
        return redirect()->route('login');
    }

}