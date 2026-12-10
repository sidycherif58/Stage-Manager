<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SupervisorController extends Controller
{
    public function index()
    {
        $supervisors = User::where('role', 'encadrant')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.supervisors.index', compact('supervisors'));
    }

    public function create()
    {
        return view('admin.supervisors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $password = 'password';
        $supervisor = User::create([
            ...$data,
            'password' => Hash::make($password),
            'role' => 'encadrant',
            'status' => 'actif',
        ]);

        return redirect()->route('admin.supervisors.index')
            ->with('success', 'Compte créé pour ' . $supervisor->name . '. Mot de passe initial : password.')
            ->with('temp_email', $supervisor->email)
            ->with('temp_password', $password);
    }

    public function resetPassword(User $supervisor)
    {
        abort_unless($supervisor->role === 'encadrant', 404);

        $password = 'password';
        $supervisor->password = Hash::make($password);
        $supervisor->save();

        return redirect()->route('admin.supervisors.index')
            ->with('success', 'Mot de passe réinitialisé à password pour ' . $supervisor->name . '.')
            ->with('temp_email', $supervisor->email)
            ->with('temp_password', $password);
    }
}
