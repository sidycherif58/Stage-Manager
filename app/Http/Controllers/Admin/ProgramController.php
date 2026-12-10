<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = Program::query()
            ->withCount('modules')
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', compact('programs'));
    }
    public function show(Program $program)
    {
        $program->load('modules.tasks');
        return view('admin.programs.show', compact('program'));
    }

    public function create()
    {
        $program = new Program([
            'level'          => 'debutant',
            'duration_value' => 1,
            'duration_unit'  => 'semaines',
            'status'         => 'actif',
        ]);

        return view('admin.programs.create', compact('program'));
    }

    public function store(Request $request)
    {
        Program::create($this->validated($request));

        return redirect()->route('admin.programs.index')
            ->with('success', 'Programme créé avec succès.');
    }

    public function edit(Program $program)
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $program->update($this->validated($request));

        return redirect()->route('admin.programs.index')
            ->with('success', 'Programme modifié avec succès.');
    }

    public function destroy(Program $program)
    {
    if ($program->enrollments()->exists()) {
        return redirect()->route('admin.programs.index')
            ->with('error', 'Impossible de supprimer ce programme : des stagiaires y sont inscrits. Passe-le en « Archivé » à la place.');
    }

    $program->delete();

    return redirect()->route('admin.programs.index')
        ->with('success', 'Programme supprimé.');
    }
    
    

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'domain'         => ['required', Rule::in(array_keys(Program::DOMAINS))],
            'level'          => ['required', Rule::in(array_keys(Program::LEVELS))],
            'description'    => ['nullable', 'string'],
            'objectives'     => ['nullable', 'string'],
            'prerequisites'  => ['nullable', 'string'],
            'tools'          => ['nullable', 'string'],
            'duration_value' => ['required', 'integer', 'min:1'],
            'duration_unit'  => ['required', Rule::in(Program::DURATION_UNITS)],
            'status'         => ['required', Rule::in(array_keys(Program::STATUSES))],
        ]);
    }
}