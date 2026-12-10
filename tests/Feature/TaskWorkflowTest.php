<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\ProgramModule;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskPublished;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TaskWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_supervisor_can_publish_a_task_and_student_can_submit_for_review(): void
    {
        Storage::fake('local');
        Notification::fake();
        [$student, $supervisor, $enrollment, $module] = $this->createAssignedEnrollment();

        $this->actingAs($supervisor)
            ->get(route('encadrant.dashboard'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee('Ajouter une tâche');

        $this->actingAs($supervisor)
            ->post(route('encadrant.tasks.store', $module), [
                'title' => 'Créer une page de présentation',
                'description' => 'Réaliser une page web.',
                'instructions' => 'Respecter les consignes du module.',
                'difficulty' => 'moyen',
                'deadline_offset_days' => 14,
                'max_score' => 20,
                'expected_deliverables' => 'Un fichier HTML et ses styles.',
                'evaluation_criteria' => 'Qualité et accessibilité.',
                'instruction_file' => UploadedFile::fake()->create('consignes.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('encadrant.dashboard'));

        $task = Task::where('title', 'Créer une page de présentation')->firstOrFail();
        Notification::assertSentTo($student, TaskPublished::class);
        Storage::disk('local')->assertExists($task->instruction_file_path);
        $this->assertSame('Un fichier HTML et ses styles.', $task->expected_deliverables);

        $this->actingAs($student)
            ->get(route('stagiaire.parcours', $enrollment))
            ->assertOk()
            ->assertSee('Créer une page de présentation')
            ->assertSee('À faire');

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $task]))
            ->assertOk()
            ->assertSee('Livrables attendus')
            ->assertSee('Qualité et accessibilité.')
            ->assertSee('Télécharger le fichier de consigne')
            ->assertSee('Publiée le');

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.instructions', [$enrollment, $task]))
            ->assertOk()
            ->assertDownload('consignes.pdf');

        $this->actingAs($student)
            ->post(route('stagiaire.tasks.start', [$enrollment, $task]))
            ->assertRedirect(route('stagiaire.tasks.show', [$enrollment, $task]));

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $task]))
            ->assertOk()
            ->assertSee('En cours');

        $this->actingAs($student)
            ->post(route('stagiaire.submissions.store', [$enrollment, $task]), [
                'comment' => 'Voici ma première version.',
            ])
            ->assertRedirect(route('stagiaire.tasks.show', [$enrollment, $task]));
        $submission = Submission::firstOrFail();

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $task]))
            ->assertSee('Soumise');

        $this->actingAs($supervisor)
            ->patch(route('reviews.update', $submission), [
                'status' => 'a_corriger',
                'review_comment' => 'Ajoute une amélioration responsive.',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $task]))
            ->assertSee('À corriger')
            ->assertSee('Ajoute une amélioration responsive.');

        $this->actingAs($student)
            ->post(route('stagiaire.submissions.store', [$enrollment, $task]), [
                'comment' => 'Version corrigée.',
            ])
            ->assertRedirect(route('stagiaire.tasks.show', [$enrollment, $task]));

        $latestSubmission = Submission::orderByDesc('version_number')->firstOrFail();
        $this->actingAs($supervisor)
            ->patch(route('reviews.update', $latestSubmission), [
                'status' => 'validee',
                'score' => 18,
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $task]))
            ->assertSee('Validée');
        $this->actingAs($student)
            ->get(route('stagiaire.dashboard'))
            ->assertSee('100%')
            ->assertSee('1 / 1 tâches validées');
    }

    public function test_supervisor_can_only_manage_tasks_in_a_program_they_supervise(): void
    {
        [, $supervisor, , $module] = $this->createAssignedEnrollment();
        $otherSupervisor = User::factory()->create(['role' => 'encadrant']);

        $this->actingAs($otherSupervisor)
            ->get(route('encadrant.tasks.create', $module))
            ->assertNotFound();

        $this->actingAs($otherSupervisor)
            ->post(route('encadrant.tasks.store', $module), [
                'title' => 'Tâche non autorisée',
                'difficulty' => 'facile',
            ])
            ->assertNotFound();

        $this->assertDatabaseMissing('tasks', ['title' => 'Tâche non autorisée']);
        $this->actingAs($supervisor)
            ->get(route('encadrant.tasks.create', $module))
            ->assertOk()
            ->assertSee('Livrables attendus');
    }

    public function test_admin_can_create_a_task_in_a_program_module(): void
    {
        [, , $enrollment, $module] = $this->createAssignedEnrollment();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.tasks.store', $module), [
                'title' => 'Tâche définie par l’administration',
                'difficulty' => 'facile',
                'expected_deliverables' => 'Un compte rendu.',
            ])
            ->assertRedirect(route('admin.programs.show', $enrollment->program_id));

        $this->assertDatabaseHas('tasks', [
            'program_module_id' => $module->id,
            'title' => 'Tâche définie par l’administration',
            'expected_deliverables' => 'Un compte rendu.',
        ]);
    }

    public function test_task_with_submissions_cannot_be_deleted(): void
    {
        [$student, $supervisor, $enrollment, $module] = $this->createAssignedEnrollment();
        $task = $module->tasks()->create(['title' => 'Tâche à conserver']);
        Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 1,
            'status' => 'en_attente',
            'submitted_at' => now(),
        ]);

        $this->actingAs($supervisor)
            ->delete(route('encadrant.tasks.destroy', $task))
            ->assertRedirect(route('encadrant.dashboard'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
        $this->assertDatabaseHas('submissions', ['task_id' => $task->id]);
    }

    public function test_module_with_submissions_cannot_be_deleted(): void
    {
        [, , $enrollment, $module] = $this->createAssignedEnrollment();
        $task = $module->tasks()->create(['title' => 'Tâche à conserver']);
        $admin = User::factory()->create(['role' => 'admin']);
        Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 1,
            'status' => 'en_attente',
            'submitted_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.modules.destroy', $module))
            ->assertRedirect(route('admin.programs.show', $enrollment->program_id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('program_modules', ['id' => $module->id]);
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
        $this->assertDatabaseHas('submissions', ['task_id' => $task->id]);
    }

    private function createAssignedEnrollment(): array
    {
        $student = User::factory()->create(['role' => 'stagiaire']);
        $supervisor = User::factory()->create(['role' => 'encadrant']);
        $program = Program::create([
            'title' => 'Développement Web',
            'domain' => 'dev_web',
            'level' => 'debutant',
        ]);
        $module = ProgramModule::create([
            'program_id' => $program->id,
            'title' => 'Module 1',
            'position' => 1,
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'supervisor_id' => $supervisor->id,
            'start_date' => today()->toDateString(),
            'status' => 'en_cours',
        ]);

        return [$student, $supervisor, $enrollment, $module];
    }
}
