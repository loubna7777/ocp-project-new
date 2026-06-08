<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Operation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    //  DASHBOARD
    public function index()
    {
        $users = User::latest()->get();

        $operations = Operation::latest()->get();

        $total = Operation::count();
        $pending = Operation::where('status', 'pending')->count();
        $completed = Operation::where('status', 'completed')->count();

        return view('admin.dashboard', compact(
            'users',
            'operations',
            'total',
            'pending',
            'completed'
        ));
    }

    //  USERS LIST (optional page separate)
    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    //  SHOW CREATE FORM (optional)
    public function create()
    {
        return view('admin.create-user');
    }

    // STORE USER
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|min:4',
            'role' => 'required'
        ]);

        //  generate username automatically
        $base = strtolower(str_replace(' ', '.', $request->name));
        $username = $base;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . $i;
            $i++;
        }

        User::create([
            'name' => $request->name,
            'username' => $username,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'User created successfully');
    }

    //  DELETE USER
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        //  prevent self delete
        if (auth()->id() == $user->id) {
            return back()->with('error', 'You cannot delete yourself');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully');
    }

    // SHOW OPERATION DETAILS
    public function show($id)
    {
        $operation = Operation::with('laboTimes')->findOrFail($id);

        return view('labo.show', compact('operation'));
    }
}