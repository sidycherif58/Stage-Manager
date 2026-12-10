<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Notifications\SubmissionReviewed;
use App\Support\NotificationDispatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionReviewController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'student_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $submissions = Submission::query()
            ->with(['enrollment.student', 'enrollment.program', 'task.module', 'files', 'links', 'reviewer'])
            ->when(
                $request->user()->isEncadrant(),
                fn ($query) => $query->whereHas(
                    'enrollment',
                    fn ($enrollments) => $enrollments->where('supervisor_id', $request->user()->id)
                )
            )
            ->when(
                $filters['student_id'] ?? null,
                fn ($query, $studentId) => $query->whereHas(
                    'enrollment',
                    fn ($enrollments) => $enrollments->where('student_id', $studentId)
                )
            )
            ->latest('submitted_at')
            ->paginate(15)
            ->withQueryString();

        return view('reviews.index', compact('submissions'));
    }

    public function update(Request $request, Submission $submission): RedirectResponse
    {
        $this->authorizeReview($request, $submission);

        $submission->loadMissing('task');
        $scoreRules = ['nullable', 'numeric', 'min:0'];
        if ($submission->task->max_score !== null) {
            $scoreRules[] = 'max:'.$submission->task->max_score;
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['validee', 'a_corriger'])],
            'review_comment' => ['required_if:status,a_corriger', 'nullable', 'string', 'max:5000'],
            'score' => $scoreRules,
        ]);

        $submission->update([
            'status' => $validated['status'],
            'review_comment' => $validated['review_comment'] ?? null,
            'reviewed_by' => $request->user()->id,
            'validated_at' => $validated['status'] === 'validee' ? now() : null,
            'score' => $validated['score'] ?? null,
        ]);

        $submission->loadMissing('enrollment.student');
        NotificationDispatcher::send(
            $submission->enrollment->student,
            new SubmissionReviewed($submission)
        );

        return back()->with(
            'success',
            $validated['status'] === 'validee' ? 'Livrable validé.' : 'Corrections demandées.'
        );
    }

    public function download(Request $request, SubmissionFile $file): StreamedResponse
    {
        $file->loadMissing('submission.enrollment');
        $this->authorizeReview($request, $file->submission);

        abort_unless(Storage::disk('local')->exists($file->file_path), 404);

        return Storage::disk('local')->download($file->file_path, $file->original_name);
    }

    private function authorizeReview(Request $request, Submission $submission): void
    {
        if ($request->user()->isAdmin()) {
            return;
        }

        abort_unless(
            $request->user()->isEncadrant()
                && (int) $submission->enrollment->supervisor_id === (int) $request->user()->id,
            404
        );
    }
}
