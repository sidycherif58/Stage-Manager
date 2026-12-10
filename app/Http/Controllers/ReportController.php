<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function report(Request $request, Enrollment $enrollment): Response
    {
        $this->authorizeEnrollment($request, $enrollment);
        $enrollment->load(['student', 'program.modules.tasks.submissions', 'supervisor']);
        $assignedTaskIds = $enrollment->tasks()->pluck('tasks.id')->all();
        foreach ($enrollment->program->modules as $module) {
            $module->setRelation(
                'tasks',
                $module->tasks->whereIn('id', $assignedTaskIds)->values()
            );
        }

        $pdf = Pdf::loadView('reports.student', compact('enrollment'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('rapport-'.$enrollment->student->name.'.pdf');
    }

    public function certificate(Request $request, Enrollment $enrollment): Response
    {
        $this->authorizeEnrollment($request, $enrollment);
        abort_unless($enrollment->status === 'terminee', 404);

        $enrollment->load(['student', 'program', 'supervisor']);
        $pdf = Pdf::loadView('reports.certificate', compact('enrollment'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('attestation-'.$enrollment->student->name.'.pdf');
    }

    private function authorizeEnrollment(Request $request, Enrollment $enrollment): void
    {
        $user = $request->user();
        abort_unless(
            $user->isAdmin()
                || (int) $enrollment->student_id === (int) $user->id
                || ($user->isEncadrant() && (int) $enrollment->supervisor_id === (int) $user->id),
            404
        );
    }
}
