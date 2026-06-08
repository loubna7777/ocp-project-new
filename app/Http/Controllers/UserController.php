<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function store(Request $request)
    {
        //  validation
        $request->validate([
            'prenom' => 'required|string',
            'nom' => 'required|string',
            'role' => 'required|string'
        ]);

        //  normalize data
        $prenom = strtolower(trim($request->prenom));
        $nom = strtolower(trim($request->nom));

        // username auto generation
        $base = substr($prenom, 0, 2) . '.' . $nom;
        $username = $base;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . $i;
            $i++;
        }

        //  create user
        User::create([
            'name' => ucfirst($prenom) . ' ' . strtoupper($nom),
            'username' => $username,
            'password' => Hash::make('123456'),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Utilisateur créé avec succès');
    }
}