<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\ProgramModule;
use App\Models\Task;
use App\Notifications\TaskPublished;
use App\Support\NotificationDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class TaskController extends Controller
{
    public function create(Request $request, ProgramModule $module)
    {
        $this->authorizeModule($request, $module);
        $task = new Task(['difficulty' => 'facile']);

        return view('admin.tasks.create', compact('module', 'task'));
    }

    public function store(Request $request, ProgramModule $module)
    {
        $this->authorizeModule($request, $module);
        $data = $this->validated($request);
        $data['position'] = Task::where('program_module_id', $module->id)->max('position') + 1;
        $file = $request->file('instruction_file');
        $path = $file?->store("task-instructions/{$module->id}", 'local');
        if ($file && $path === false) {
            throw new \RuntimeException('Le stockage du fichier de consigne a échoué.');
        }
        if ($path) {
            $data['instruction_file_path'] = $path;
            $data['instruction_file_name'] = $file->getClientOriginalName();
        }

        try {
            $task = $module->tasks()->create($data);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        Enrollment::with('student')
            ->where('program_id', $module->program_id)
            ->where('status', 'en_cours')
            ->whereHas('student', fn ($query) => $query->where('status', 'actif'))
            ->get()
            ->each(function (Enrollment $enrollment) use ($task): void {
                $enrollment->tasks()->syncWithoutDetaching([$task->id]);
                NotificationDispatcher::send($enrollment->student, new TaskPublished($task, $enrollment));
            });

        return $this->taskRedirect($request, $module)
            ->with('success', 'Tâche ajoutée.');
    }

    public function edit(Request $request, Task $task)
    {
        $module = $task->module;
        $this->authorizeModule($request, $module);

        return view('admin.tasks.edit', compact('task', 'module'));
    }

    public function update(Request $request, Task $task)
    {
        $task->loadMissing('module');
        $this->authorizeModule($request, $task->module);
        $data = $this->validated($request);
        $file = $request->file('instruction_file');
        $oldPath = $task->instruction_file_path;
        $newPath = $file?->store("task-instructions/{$task->module->id}", 'local');
        if ($file && $newPath === false) {
            throw new \RuntimeException('Le stockage du fichier de consigne a échoué.');
        }
        if ($newPath) {
            $data['instruction_file_path'] = $newPath;
            $data['instruction_file_name'] = $file->getClientOriginalName();
        } elseif ($request->boolean('remove_instruction_file')) {
            $data['instruction_file_path'] = null;
            $data['instruction_file_name'] = null;
        }

        try {
            $task->update($data);
        } catch (Throwable $exception) {
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }

            throw $exception;
        }

        if ($oldPath && ($newPath || $request->boolean('remove_instruction_file'))) {
            Storage::disk('local')->delete($oldPath);
        }

        return $this->taskRedirect($request, $task->module)
            ->with('success', 'Tâche modifiée.');
    }

    public function destroy(Request $request, Task $task)
    {
        $task->loadMissing('module');
        $this->authorizeModule($request, $task->module);
        if ($task->submissions()->exists() || $task->progresses()->exists()) {
            return $this->taskRedirect($request, $task->module)
                ->with('error', 'Impossible de supprimer cette tâche : elle a déjà été commencée ou des livrables y sont associés.');
        }

        $module = $task->module;
        $filePath = $task->instruction_file_path;
        $task->delete();
        if ($filePath) {
            Storage::disk('local')->delete($filePath);
        }

        return $this->taskRedirect($request, $module)
            ->with('success', 'Tâche supprimée.');
    }

    public function downloadInstruction(Request $request, Task $task): StreamedResponse
    {
        $task->loadMissing('module');
        $this->authorizeModule($request, $task->module);
        abort_unless($task->instruction_file_path && Storage::disk('local')->exists($task->instruction_file_path), 404);

        return Storage::disk('local')->download(
            $task->instruction_file_path,
            $task->instruction_file_name ?? basename($task->instruction_file_path)
        );
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'                => ['required', 'string', 'max:255'],
            'description'          => ['nullable', 'string'],
            'instructions'         => ['nullable', 'string'],
            'difficulty'           => ['required', Rule::in(array_keys(Task::DIFFICULTIES))],
            'deadline_offset_days' => ['nullable', 'integer', 'min:0'],
            'max_score'            => ['nullable', 'integer', 'min:1'],
            'expected_deliverables' => ['nullable', 'string', 'max:10000'],
            'evaluation_criteria'   => ['nullable', 'string', 'max:10000'],
            'instruction_file'      => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,odt,ppt,pptx,xls,xlsx,jpg,jpeg,png,webp'],
            'remove_instruction_file' => ['sometimes', 'boolean'],
        ]);
        unset($data['remove_instruction_file']);

        return $data;
    }

    private function authorizeModule(Request $request, ProgramModule $module): void
    {
        $user = $request->user();
        abort_unless(
            $user->isAdmin()
                || ($user->isEncadrant() && Enrollment::where('supervisor_id', $user->id)
                    ->where('program_id', $module->program_id)
                    ->exists()),
            404
        );
    }

    private function taskRedirect(Request $request, ProgramModule $module): \Illuminate\Http\RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.programs.show', $module->program_id);
        }

        return redirect()->route('encadrant.dashboard');
    }
}