<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('username', 'password'))) {

            $request->session()->regenerate();

            $role = auth()->user()->role;

            return match ($role) {
                'admin' => redirect('/admin'),
                'labo' => redirect('/labo'),
                default => redirect('/production'),
            };
        }

        return back()->withErrors([
            'username' => 'Username ou mot de passe incorrect'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}