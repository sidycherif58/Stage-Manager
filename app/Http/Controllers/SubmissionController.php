<?php

namespace App\Http\Controllers;


use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\TaskProgress;
use App\Models\Task;
use App\Notifications\SubmissionSubmitted;
use App\Support\NotificationDispatcher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;


class SubmissionController extends Controller
{
    public function create(Request $request, Enrollment $enrollment, Task $task): RedirectResponse
    {
        $this->ensureStudentOwnsTask($request, $enrollment, $task);

        return redirect()->route('stagiaire.tasks.show', [$enrollment, $task]);
    }

    public function store(Request $request, Enrollment $enrollment, Task $task): RedirectResponse
    {
        $this->ensureStudentOwnsTask($request, $enrollment, $task);

        $validated = $request->validate([
            'comment' => ['nullable', 'string', 'max:5000'],
            'files' => ['nullable', 'array', 'max:5'],
            'files.*' => ['file','max:10240','mimes:pdf,doc,docx,odt,ppt,pptx,xls,xlsx,jpg,jpeg,png,webp',],
            'links' => ['nullable', 'array', 'max:10'],
            'links.*.type' => ['required_with:links.*.url', 'nullable', 'in:github,deploiement,autre'],
            'links.*.url' => ['nullable', 'url', 'max:2048'],
        ]);

        $files = $request->file('files', []);
        $links = collect($validated['links'] ?? [])->filter(fn (array $link) => filled($link['url'] ?? null))->values();

        if (count($files) === 0 && $links->isEmpty() && blank($validated['comment'] ?? null)) {
            throw ValidationException::withMessages(['files' => 'Ajoute au moins un fichier, un lien ou un commentaire.',]);
        }

        $storedPaths = [];

        try {
            $submission = DB::transaction(function () use (
                $enrollment,
                $task,
                $validated,
                $files,
                $links,
                &$storedPaths
            ): Submission {
                $lastVersion = Submission::query()->where('enrollment_id', $enrollment->id)->where('task_id', $task->id)->lockForUpdate()->max('version_number');
                TaskProgress::firstOrCreate(
                    ['enrollment_id' => $enrollment->id, 'task_id' => $task->id],
                    ['started_at' => now()]
                );

                $submission = Submission::create([
                    'enrollment_id' => $enrollment->id,
                    'task_id' => $task->id,
                    'version_number' => ((int) $lastVersion) + 1,
                    'status' => 'en_attente',
                    'comment' => $validated['comment'] ?? null,
                    'submitted_at' => now(),
                ]);

                foreach ($files as $file) {
                    $path = $file->store(
                        "submissions/{$enrollment->id}/{$task->id}",
                        'local'
                    );

                    if ($path === false) {
                        throw new \RuntimeException('Le stockage du fichier a échoué.');
                    }

                    $storedPaths[] = $path;

                    $submission->files()->create([
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }

                foreach ($links as $link) {
                    $submission->links()->create([
                        'type' => $link['type'] ?? 'autre',
                        'url' => $link['url'],
                    ]);
                }

                return $submission;
            });
        } catch (\Throwable $exception) {
            if ($storedPaths !== []) {
                Storage::disk('local')->delete($storedPaths);
            }

            throw $exception;
        }

        $submission->loadMissing(['enrollment.supervisor']);
        $recipients = collect();
        if ($submission->enrollment->supervisor) {
            $recipients->push($submission->enrollment->supervisor);
        } else {
            $recipients = User::where('role', 'admin')->where('status', 'actif')->get();
        }
        $recipients->each(fn (User $recipient) => NotificationDispatcher::send(
            $recipient,
            new SubmissionSubmitted($submission)
        ));

        return redirect()
            ->route('stagiaire.tasks.show', [$enrollment, $task])->with('success', "Version {$submission->version_number} envoyée.");
    }

    private function ensureStudentOwnsTask(Request $request, Enrollment $enrollment, Task $task): void
    {
        abort_unless(
            (int) $enrollment->student_id === (int) $request->user()->id,
            404
        );

        $task->loadMissing('module');

        abort_unless(
            (int) $task->module->program_id === (int) $enrollment->program_id
                && $enrollment->tasks()->where('tasks.id', $task->id)->exists(),
            404
        );
    }
}