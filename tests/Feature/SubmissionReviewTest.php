<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\ProgramModule;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubmissionReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_supervisor_can_download_request_corrections_and_validate_a_submission(): void
    {
        Storage::fake('local');
        [$student, $supervisor, $enrollment, $submission, $file] = $this->createSubmission();
        Storage::disk('local')->put($file->file_path, 'contenu du livrable');

        $this->actingAs($supervisor)
            ->get(route('reviews.index'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee('Créer une page');

        $this->actingAs($supervisor)
            ->get(route('reviews.files.download', $file))
            ->assertOk()
            ->assertDownload('travail.pdf');

        $this->actingAs($supervisor)
            ->patch(route('reviews.update', $submission), [
                'status' => 'a_corriger',
            ])
            ->assertSessionHasErrors('review_comment');

        $this->actingAs($supervisor)
            ->patch(route('reviews.update', $submission), [
                'status' => 'a_corriger',
                'review_comment' => 'Merci de compléter la documentation.',
                'score' => '78.5',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('78.50', $submission->fresh()->score);
        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'status' => 'a_corriger',
            'review_comment' => 'Merci de compléter la documentation.',
            'reviewed_by' => $supervisor->id,
            'validated_at' => null,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('reviews.update', $submission), [
                'status' => 'validee',
                'review_comment' => 'Travail validé.',
                'score' => '101',
            ])
            ->assertSessionHasErrors('score');

        $this->actingAs($supervisor)
            ->patch(route('reviews.update', $submission), [
                'status' => 'validee',
                'review_comment' => 'Travail validé.',
                'score' => '92',
            ])
            ->assertSessionHasNoErrors();

        $submission->refresh();
        $this->assertSame('validee', $submission->status);
        $this->assertSame($supervisor->id, $submission->reviewed_by);
        $this->assertNotNull($submission->validated_at);
        $this->assertSame('Travail validé.', $submission->review_comment);
        $this->assertSame('92.00', $submission->score);
    }

    public function test_supervisor_cannot_access_submissions_or_files_for_an_unassigned_student(): void
    {
        [, , , $submission, $file] = $this->createSubmission();
        $otherSupervisor = User::factory()->create([
            'role' => 'encadrant',
            'status' => 'actif',
        ]);

        $this->actingAs($otherSupervisor)
            ->get(route('reviews.index'))
            ->assertOk()
            ->assertDontSee('Créer une page');

        $this->actingAs($otherSupervisor)
            ->patch(route('reviews.update', $submission), [
                'status' => 'validee',
            ])
            ->assertNotFound();

        $this->actingAs($otherSupervisor)
            ->get(route('reviews.files.download', $file))
            ->assertNotFound();

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'status' => 'en_attente',
        ]);
    }

    public function test_supervisor_can_filter_submissions_to_one_assigned_student(): void
    {
        [$student, $supervisor, , $submission] = $this->createSubmission();
        [$otherStudent, , , $otherSubmission] = $this->createSubmission();
        $student->update(['name' => 'Stagiaire suivi']);
        $otherStudent->update(['name' => 'Autre stagiaire']);
        $otherSubmission->enrollment->update(['supervisor_id' => $supervisor->id]);

        $this->actingAs($supervisor)
            ->get(route('reviews.index', ['student_id' => $student->id]))
            ->assertOk()
            ->assertSee('Stagiaire suivi')
            ->assertDontSee('Autre stagiaire');
    }

    public function test_administrator_can_review_submissions_from_any_enrollment(): void
    {
        [, , , $submission] = $this->createSubmission();
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'actif',
        ]);

        $this->actingAs($admin)
            ->patch(route('reviews.update', $submission), [
                'status' => 'validee',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'status' => 'validee',
            'reviewed_by' => $admin->id,
        ]);
    }

    private function createSubmission(): array
    {
        $student = User::factory()->create([
            'role' => 'stagiaire',
            'status' => 'actif',
        ]);
        $supervisor = User::factory()->create([
            'role' => 'encadrant',
            'status' => 'actif',
        ]);
        $program = Program::create([
            'title' => 'Développement Web',
            'domain' => 'dev_web',
            'level' => 'debutant',
        ]);
        $module = ProgramModule::create([
            'program_id' => $program->id,
            'title' => 'Module 1',
        ]);
        $task = Task::create([
            'program_module_id' => $module->id,
            'title' => 'Créer une page',
            'max_score' => 100,
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'supervisor_id' => $supervisor->id,
            'start_date' => now()->toDateString(),
        ]);
        $submission = Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 1,
            'status' => 'en_attente',
            'comment' => 'Voici mon travail.',
            'submitted_at' => now(),
        ]);
        $file = SubmissionFile::create([
            'submission_id' => $submission->id,
            'original_name' => 'travail.pdf',
            'file_path' => "submissions/{$enrollment->id}/{$task->id}/travail.pdf",
            'mime_type' => 'application/pdf',
            'file_size' => 20,
        ]);

        return [$student, $supervisor, $enrollment, $submission, $file];
    }
}
