<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinalEvaluationController extends Controller
{
    public function edit(Request $request, Enrollment $enrollment): View
    {
        $this->authorizeEnrollment($request, $enrollment);
        $enrollment->load(['student', 'program', 'supervisor']);

        return view('evaluations.final', compact('enrollment'));
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $this->authorizeEnrollment($request, $enrollment);

        $data = $request->validate([
            'final_score' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'final_comment' => ['nullable', 'string', 'max:5000'],
        ]);

        $enrollment->update([
            ...$data,
            'evaluated_by' => $request->user()->id,
            'evaluated_at' => now(),
        ]);

        return back()->with('success', 'Évaluation finale enregistrée.');
    }

    private function authorizeEnrollment(Request $request, Enrollment $enrollment): void
    {
        abort_unless(
            $request->user()->isAdmin()
                || ($request->user()->isEncadrant()
                    && (int) $enrollment->supervisor_id === (int) $request->user()->id),
            404
        );
    }
}
