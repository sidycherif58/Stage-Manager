<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\ProgramModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    public function create(Program $program)
    {
        $module = new ProgramModule();

        return view('admin.modules.create', compact('program', 'module'));
    }

    public function store(Request $request, Program $program)
    {
        $data = $this->validated($request);

        $data['position'] = ProgramModule::where('program_id', $program->id)->max('position') + 1;

        $program->modules()->create($data);

        return redirect()->route('admin.programs.show', $program)
            ->with('success', 'Module ajouté.');
    }

    public function edit(ProgramModule $module)
    {
        return view('admin.modules.edit', compact('module'));
    }

    public function update(Request $request, ProgramModule $module)
    {
        $module->update($this->validated($request));

        return redirect()->route('admin.programs.show', $module->program_id)
            ->with('success', 'Module modifié.');
    }

    public function destroy(ProgramModule $module)
    {
        if ($module->tasks()->where(function ($query) {
            $query->whereHas('submissions')->orWhereHas('progresses');
        })->exists()) {
            return redirect()->route('admin.programs.show', $module->program_id)
                ->with('error', 'Impossible de supprimer ce module : au moins une tâche a été commencée ou possède des livrables.');
        }

        $programId = $module->program_id;
        $instructionPaths = $module->tasks()->whereNotNull('instruction_file_path')->pluck('instruction_file_path')->all();
        $module->delete();
        if ($instructionPaths !== []) {
            Storage::disk('local')->delete($instructionPaths);
        }

        return redirect()->route('admin.programs.show', $programId)
            ->with('success', 'Module supprimé.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'objectives'    => ['nullable', 'string'],
            'duration_days' => ['nullable', 'integer', 'min:1'],
        ]);
    }
}