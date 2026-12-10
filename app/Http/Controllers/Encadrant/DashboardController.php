<?php

namespace App\Http\Controllers\Encadrant;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Support\EnrollmentProgressCalculator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, EnrollmentProgressCalculator $progressCalculator): View
    {
        $enrollments = Enrollment::with(['student', 'program.modules.tasks', 'tasks', 'submissions'])
            ->where('supervisor_id', $request->user()->id)
            ->latest()
            ->get();
        $enrollmentIds = $enrollments->modelKeys();

        foreach ($enrollments as $enrollment) {
            $progressCalculator->annotate($enrollment);
        }

        $stats = [
            'students' => $enrollments->pluck('student_id')->unique()->count(),
            'active_enrollments' => $enrollments->where('status', 'en_cours')->count(),
            'pending_submissions' => Submission::whereIn('enrollment_id', $enrollmentIds)->where('status', 'en_attente')->count(),
        ];

        return view('encadrant.dashboard', compact('stats', 'enrollments'));
    }
}
