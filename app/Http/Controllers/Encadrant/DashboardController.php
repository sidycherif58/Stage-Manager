<?php

namespace App\Http\Controllers\Encadrant;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $enrollments = Enrollment::with(['student', 'program.modules.tasks', 'tasks', 'submissions'])
            ->where('supervisor_id', $request->user()->id)
            ->latest()
            ->get();
        $enrollmentIds = $enrollments->modelKeys();

        foreach ($enrollments as $enrollment) {
            $assignedTaskIds = $enrollment->tasks->modelKeys();
            $latestSubmissions = $enrollment->submissions
                ->whereIn('task_id', $assignedTaskIds)
                ->sortByDesc('version_number')
                ->unique('task_id');
            $totalTasks = count($assignedTaskIds);
            $validatedTasks = $latestSubmissions->where('status', 'validee')->count();

            $enrollment->setAttribute('assigned_tasks_count', $totalTasks);
            $enrollment->setAttribute('validated_tasks_count', $validatedTasks);
            $enrollment->setAttribute(
                'progress_percentage',
                $totalTasks > 0 ? (int) round(($validatedTasks / $totalTasks) * 100) : 0
            );
        }

        $stats = [
            'students' => $enrollments->pluck('student_id')->unique()->count(),
            'active_enrollments' => $enrollments->where('status', 'en_cours')->count(),
            'pending_submissions' => Submission::whereIn('enrollment_id', $enrollmentIds)->where('status', 'en_attente')->count(),
        ];

        return view('encadrant.dashboard', compact('stats', 'enrollments'));
    }
}
