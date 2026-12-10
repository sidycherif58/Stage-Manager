<?php

namespace App\Support;

use App\Models\Enrollment;

class EnrollmentProgressCalculator
{
    public function annotate(Enrollment $enrollment): void
    {
        $enrollment->loadMissing(['tasks', 'submissions']);
        $assignedTaskIds = $enrollment->tasks->modelKeys();
        $latestSubmissions = $enrollment->submissions
            ->whereIn('task_id', $assignedTaskIds)
            ->sortByDesc('version_number')
            ->unique('task_id');
        $assignedTasksCount = count($assignedTaskIds);
        $validatedTasksCount = $latestSubmissions->where('status', 'validee')->count();

        $enrollment->setAttribute('assigned_tasks_count', $assignedTasksCount);
        $enrollment->setAttribute('validated_tasks_count', $validatedTasksCount);
        $enrollment->setAttribute(
            'progress_percentage',
            $assignedTasksCount > 0
                ? (int) round(($validatedTasksCount / $assignedTasksCount) * 100)
                : 0
        );
    }
}
