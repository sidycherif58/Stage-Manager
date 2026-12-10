<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\ProgramModule;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_stagiaire_can_submit_work_and_create_a_new_version_without_overwriting_the_previous_one(): void
    {
        Storage::fake('local');
        [$student, $enrollment, $task] = $this->createTaskForStudent();

        $this->actingAs($student)
            ->post(route('stagiaire.submissions.store', [$enrollment, $task]), [
                'comment' => 'Première version',
                'files' => [UploadedFile::fake()->create('travail.pdf', 100, 'application/pdf')],
                'links' => [
                    ['type' => 'github', 'url' => 'https://github.com/example/project'],
                ],
            ])
            ->assertRedirect(route('stagiaire.tasks.show', [$enrollment, $task]));

        $this->assertDatabaseHas('submissions', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 1,
            'status' => 'en_attente',
        ]);
        $this->assertDatabaseHas('submission_links', [
            'type' => 'github',
            'url' => 'https://github.com/example/project',
        ]);

        $firstFile = Submission::query()->where('version_number', 1)->firstOrFail()->files()->firstOrFail();
        Storage::disk('local')->assertExists($firstFile->file_path);

        $this->actingAs($student)
            ->post(route('stagiaire.submissions.store', [$enrollment, $task]), [
                'comment' => 'Version corrigée',
            ])
            ->assertRedirect(route('stagiaire.tasks.show', [$enrollment, $task]));

        $this->assertDatabaseCount('submissions', 2);
        $this->assertDatabaseHas('submissions', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 2,
            'comment' => 'Version corrigée',
        ]);
        $this->assertDatabaseHas('submissions', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 1,
            'comment' => 'Première version',
        ]);

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $task]))
            ->assertOk()
            ->assertSee('<form method="POST"', false)
            ->assertSee('Version 2')
            ->assertSee('Première version');
    }

    public function test_a_stagiaire_cannot_submit_work_to_another_students_enrollment(): void
    {
        [$student] = $this->createTaskForStudent();
        [, $otherEnrollment, $otherTask] = $this->createTaskForStudent();

        $this->actingAs($student)
            ->post(route('stagiaire.submissions.store', [$otherEnrollment, $otherTask]), [
                'comment' => 'Accès interdit',
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_a_stagiaire_cannot_open_or_submit_a_task_not_assigned_to_their_enrollment(): void
    {
        [$student, $enrollment, $assignedTask] = $this->createTaskForStudent();
        $unassignedTask = Task::create([
            'program_module_id' => $assignedTask->program_module_id,
            'title' => 'Tâche non attribuée',
        ]);

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $unassignedTask]))
            ->assertNotFound();

        $this->actingAs($student)
            ->post(route('stagiaire.submissions.store', [$enrollment, $unassignedTask]), [
                'comment' => 'Accès interdit',
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_getting_the_submission_url_redirects_to_the_task_instead_of_showing_a_method_error(): void
    {
        [$student, $enrollment, $task] = $this->createTaskForStudent();

        $this->actingAs($student)
            ->get(route('stagiaire.submissions.create', [$enrollment, $task]))
            ->assertRedirect(route('stagiaire.tasks.show', [$enrollment, $task]));

        $this->assertDatabaseCount('submissions', 0);
    }

    private function createTaskForStudent(): array
    {
        $student = User::factory()->create([
            'role' => 'stagiaire',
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
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => now()->toDateString(),
        ]);
        $enrollment->tasks()->sync([$task->id]);

        return [$student, $enrollment, $task];
    }
}
