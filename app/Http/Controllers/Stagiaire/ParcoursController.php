<?php

namespace App\Http\Controllers\Stagiaire;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\TaskProgress;
use App\Models\Task;

class ParcoursController extends Controller
{
    public function show(Enrollment $enrollment)
    {
        $this->checkOwner($enrollment);

        $enrollment->load(['program.modules.tasks', 'supervisor']);
        $assignedTaskIds = $enrollment->tasks()->pluck('tasks.id')->map(fn ($id) => (int) $id)->all();
        foreach ($enrollment->program->modules as $module) {
            $module->setRelation(
                'tasks',
                $module->tasks->whereIn('id', $assignedTaskIds)->values()
            );
        }
        $taskStatuses = $this->taskStatuses($enrollment);

        return view('stagiaire.parcours', compact('enrollment', 'taskStatuses'));
    }

    public function task(Enrollment $enrollment, Task $task)
    {
        $this->checkTaskAccess($enrollment, $task);

        $submissions = Submission::query()
            ->with(['files', 'links', 'reviewer'])
            ->where('enrollment_id', $enrollment->id)
            ->where('task_id', $task->id)
            ->orderByDesc('version_number')
            ->get();
        $taskStatuses = $this->taskStatuses($enrollment);
        $taskStatus = $taskStatuses[$task->id] ?? 'a_faire';

        return view('stagiaire.task', compact('enrollment', 'task', 'submissions', 'taskStatus'));
    }

    public function start(Enrollment $enrollment, Task $task)
    {
        $this->checkTaskAccess($enrollment, $task);

        TaskProgress::firstOrCreate(
            ['enrollment_id' => $enrollment->id, 'task_id' => $task->id],
            ['started_at' => now()]
        );

        return redirect()->route('stagiaire.tasks.show', [$enrollment, $task])
            ->with('success', 'Tâche commencée.');
    }

    public function downloadInstruction(Enrollment $enrollment, Task $task): StreamedResponse
    {
        $this->checkTaskAccess($enrollment, $task);
        abort_unless($task->instruction_file_path && Storage::disk('local')->exists($task->instruction_file_path), 404);

        return Storage::disk('local')->download(
            $task->instruction_file_path,
            $task->instruction_file_name ?? basename($task->instruction_file_path)
        );
    }

    private function taskStatuses(Enrollment $enrollment): array
    {
        $enrollment->loadMissing('program.modules.tasks');
        $latestSubmissions = Submission::query()
            ->where('enrollment_id', $enrollment->id)
            ->orderByDesc('version_number')
            ->get()
            ->unique('task_id')
            ->keyBy('task_id');
        $progresses = TaskProgress::where('enrollment_id', $enrollment->id)
            ->get()
            ->keyBy('task_id');
        $statuses = [];

        foreach ($enrollment->program->modules as $module) {
            foreach ($module->tasks as $task) {
                $submission = $latestSubmissions->get($task->id);
                if ($submission) {
                    $statuses[$task->id] = match ($submission->status) {
                        'validee' => 'validee',
                        'a_corriger' => 'a_corriger',
                        default => 'soumise',
                    };
                    continue;
                }

                $deadline = $enrollment->deadlineFor($task);
                if ($deadline && $deadline->lt(today())) {
                    $statuses[$task->id] = 'en_retard';
                    continue;
                }

                $statuses[$task->id] = $progresses->has($task->id) ? 'en_cours' : 'a_faire';
            }
        }

        return $statuses;
    }

    private function checkTaskAccess(Enrollment $enrollment, Task $task): void
    {
        $this->checkOwner($enrollment);
        $task->loadMissing('module');
        abort_unless(
            (int) $task->module->program_id === (int) $enrollment->program_id
                && $enrollment->tasks()->where('tasks.id', $task->id)->exists(),
            404
        );
    }

    private function checkOwner(Enrollment $enrollment): void
    {
        abort_unless($enrollment->student_id === Auth::id(), 404);
    }
}