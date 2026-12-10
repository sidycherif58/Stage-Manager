<?php

namespace App\Http\Controllers\Stagiaire;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with([
            'program.modules.tasks',
            'supervisor',
        ])
            ->withCount('tasks')
            ->where('student_id', Auth::id())->latest()->get();

        $submissionStats = Submission::query()
            ->whereIn('enrollment_id', $enrollments->modelKeys())
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('task_assignments')
                    ->whereColumn('task_assignments.enrollment_id', 'submissions.enrollment_id')
                    ->whereColumn('task_assignments.task_id', 'submissions.task_id');
            })
            ->selectRaw(
                "enrollment_id, COUNT(*) as submission_count,
                COUNT(DISTINCT CASE WHEN status = ? AND version_number = (
                    SELECT MAX(latest.version_number) FROM submissions as latest
                    WHERE latest.enrollment_id = submissions.enrollment_id
                    AND latest.task_id = submissions.task_id
                ) THEN task_id END) as validated_tasks_count,
                COUNT(DISTINCT CASE WHEN status = ? AND version_number = (
                    SELECT MAX(latest.version_number) FROM submissions as latest
                    WHERE latest.enrollment_id = submissions.enrollment_id
                    AND latest.task_id = submissions.task_id
                ) THEN task_id END) as pending_submissions_count",
                ['validee', 'en_attente']
            )
            ->groupBy('enrollment_id')
            ->get()
            ->keyBy('enrollment_id');

        foreach ($enrollments as $enrollment) {
            $stats = $submissionStats->get($enrollment->id);
            $totalTasks = (int) $enrollment->tasks_count;
            $validatedTasks = (int) ($stats->validated_tasks_count ?? 0);

            $enrollment->setAttribute('total_tasks_count', $totalTasks);
            $enrollment->setAttribute('validated_tasks_count', $validatedTasks);
            $enrollment->setAttribute('submission_count', (int) ($stats->submission_count ?? 0));
            $enrollment->setAttribute('pending_submissions_count', (int) ($stats->pending_submissions_count ?? 0));
            $enrollment->setAttribute(
                'progress_percentage',
                $totalTasks > 0 ? (int) round(($validatedTasks / $totalTasks) * 100) : 0
            );
        }

        $upcoming = new Collection;
        foreach ($enrollments->where('status', 'en_cours') as $enrollment) {
            $enrollment->load('program.modules.tasks');
            $latestSubmissions = Submission::where('enrollment_id', $enrollment->id)
                ->orderByDesc('version_number')
                ->get()
                ->unique('task_id')
                ->keyBy('task_id');
            $assignedTaskIds = $enrollment->tasks->modelKeys();
            foreach ($enrollment->program->modules as $module) {
                foreach ($module->tasks as $task) {
                    if (! in_array($task->id, $assignedTaskIds)) {
                        continue;
                    }
                    $deadline = $enrollment->deadlineFor($task);
                    $latestSubmission = $latestSubmissions->get($task->id);
                    if ($deadline && $deadline->gte(today()) && $latestSubmission?->status !== 'validee') {
                        $upcoming->push([
                            'task' => $task,
                            'enrollment' => $enrollment,
                            'deadline' => $deadline,
                        ]);
                    }
                }
            }
        }
        $upcoming = $upcoming->sortBy(fn (array $item) => $item['deadline'])->take(5);

        $current = $enrollments->where('status', 'en_cours');
        $history = $enrollments->where('status', '!=', 'en_cours');

        return view('stagiaire.dashboard', compact('current', 'history', 'upcoming'));
    }
}