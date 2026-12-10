<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentTaskAssignmentController extends Controller
{
    public function edit(User $student): View
    {
        abort_unless($student->role === 'stagiaire', 404);

        $enrollments = Enrollment::query()
            ->with(['program.modules.tasks', 'supervisor'])
            ->with('tasks')
            ->where('student_id', $student->id)
            ->where('status', 'en_cours')
            ->latest()
            ->get();

        return view('admin.students.tasks', compact('student', 'enrollments'));
    }

    public function update(Request $request, User $student, Enrollment $enrollment): RedirectResponse
    {
        abort_unless($student->role === 'stagiaire', 404);
        abort_unless(
            (int) $enrollment->student_id === (int) $student->id
                && $enrollment->status === 'en_cours',
            404
        );

        $validated = $request->validate([
            'tasks' => ['nullable', 'array'],
            'tasks.*' => ['required', 'integer', 'distinct', 'exists:tasks,id'],
        ]);
        $taskIds = collect($validated['tasks'] ?? [])->map(fn ($id) => (int) $id);
        $validTaskIds = Task::query()
            ->whereIn('id', $taskIds)
            ->whereHas('module', fn ($query) => $query->where('program_id', $enrollment->program_id))
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        if ($taskIds->diff($validTaskIds)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'tasks' => 'Une ou plusieurs tâches ne font pas partie du programme de cette inscription.',
            ]);
        }

        $currentlyAssigned = $enrollment->tasks()->pluck('tasks.id')->map(fn ($id) => (int) $id);
        $removedTaskIds = $currentlyAssigned->diff($taskIds);
        $hasWork = DB::table('task_progresses')
            ->where('enrollment_id', $enrollment->id)
            ->whereIn('task_id', $removedTaskIds)
            ->exists();
        $hasSubmissions = DB::table('submissions')
            ->where('enrollment_id', $enrollment->id)
            ->whereIn('task_id', $removedTaskIds)
            ->exists();

        if ($hasWork || $hasSubmissions) {
            throw ValidationException::withMessages([
                'tasks' => 'Une tâche commencée ou ayant déjà un livrable ne peut pas être retirée.',
            ]);
        }

        $enrollment->tasks()->sync($taskIds->all());

        return redirect()->route('admin.students.tasks.edit', $student)
            ->with('success', 'Les tâches du programme ont été mises à jour pour '.$student->name.'.');
    }
}
