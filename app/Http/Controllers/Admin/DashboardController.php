<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Program;
use App\Models\Submission;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'students' => User::where('role', 'stagiaire')->count(),
            'active_enrollments' => Enrollment::where('status', 'en_cours')->count(),
            'programs' => Program::where('status', 'actif')->count(),
            'pending_submissions' => Submission::where('status', 'en_attente')->count(),
        ];

        $chartData = [
            'en_cours' => Enrollment::where('status', 'en_cours')->count(),
            'terminee' => Enrollment::where('status', 'terminee')->count(),
            'abandonnee' => Enrollment::where('status', 'abandonnee')->count(),
        ];

        return view('admin.dashboard', compact('stats', 'chartData'));
    }
}
