<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = User::where('role', 'stagiaire')
            ->withCount('enrollments')
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('name', 'like', "%{$s}%")
                      ->orWhere('email', 'like', "%{$s}%");
                });
            })
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $student = new User();

        return view('admin.students.create', compact('student'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'       => ['nullable', 'string', 'max:30'],
            'institution' => ['nullable', 'string', 'max:255'],
            'study_level' => ['nullable', 'string', 'max:255'],
        ]);

        $password = 'password';

        $student = new User($data);
        $student->password = Hash::make($password);
        $student->role = 'stagiaire';
        $student->status = 'actif';
        $student->save();

        return redirect()->route('admin.students.index')
            ->with('success', 'Compte créé pour ' . $student->name . '. Mot de passe initial : password.')
            ->with('temp_email', $student->email)
            ->with('temp_password', $password);
    }

    public function edit(User $student)
    {
        abort_unless($student->role === 'stagiaire', 404);

        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        abort_unless($student->role === 'stagiaire', 404);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email,' . $student->id],
            'phone'       => ['nullable', 'string', 'max:30'],
            'institution' => ['nullable', 'string', 'max:255'],
            'study_level' => ['nullable', 'string', 'max:255'],
        ]);

        $student->update($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'Stagiaire modifié.');
    }

    public function toggleStatus(User $student)
    {
        abort_unless($student->role === 'stagiaire', 404);

        $student->status = $student->status === 'actif' ? 'suspendu' : 'actif';
        $student->save();

        return redirect()->route('admin.students.index')
            ->with('success', $student->status === 'actif' ? 'Compte réactivé.' : 'Compte suspendu.');
    }

    public function resetPassword(User $student)
    {
        abort_unless($student->role === 'stagiaire', 404);

        $password = 'password';
        $student->password = Hash::make($password);
        $student->save();

        return redirect()->route('admin.students.index')
            ->with('success', 'Mot de passe réinitialisé à password pour ' . $student->name . '.')
            ->with('temp_email', $student->email)
            ->with('temp_password', $password);
    }
}