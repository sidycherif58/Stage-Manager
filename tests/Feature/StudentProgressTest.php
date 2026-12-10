<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\ProgramModule;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StudentProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_progress_counts_only_validated_tasks(): void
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
        $firstTask = Task::create([
            'program_module_id' => $module->id,
            'title' => 'Créer une page',
        ]);
        Task::create([
            'program_module_id' => $module->id,
            'title' => 'Créer un formulaire',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => now()->toDateString(),
        ]);
        $enrollment->tasks()->sync($program->tasks()->pluck('tasks.id')->all());
        $submission = Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $firstTask->id,
            'version_number' => 1,
            'status' => 'en_attente',
            'submitted_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('stagiaire.dashboard'))
            ->assertOk()
            ->assertSee('0%')
            ->assertSee('0 / 2 tâches validées')
            ->assertSee('1 livrable soumis');

        $submission->update([
            'status' => 'validee',
            'validated_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('stagiaire.dashboard'))
            ->assertOk()
            ->assertSee('50%')
            ->assertSee('1 / 2 tâches validées')
            ->assertSee('0 en attente de validation');
    }

    public function test_only_the_latest_submission_version_counts_as_validated(): void
    {
        $student = User::factory()->create(['role' => 'stagiaire']);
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
        Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 1,
            'status' => 'validee',
            'submitted_at' => now(),
        ]);
        $latestSubmission = Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'version_number' => 2,
            'status' => 'a_corriger',
            'submitted_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('stagiaire.dashboard'))
            ->assertOk()
            ->assertSee('0%')
            ->assertSee('0 / 1 tâches validées');

        $latestSubmission->update([
            'status' => 'validee',
            'validated_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('stagiaire.dashboard'))
            ->assertOk()
            ->assertSee('100%')
            ->assertSee('1 / 1 tâches validées');
    }

    public function test_task_without_submission_becomes_late_after_its_deadline(): void
    {
        $student = User::factory()->create(['role' => 'stagiaire']);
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
            'deadline_offset_days' => 0,
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => today()->subDay()->toDateString(),
        ]);
        $enrollment->tasks()->sync([$task->id]);

        Carbon::setTestNow(today());
        try {
            $this->actingAs($student)
                ->post(route('stagiaire.tasks.start', [$enrollment, $task]))
                ->assertRedirect(route('stagiaire.tasks.show', [$enrollment, $task]));

            $this->actingAs($student)
                ->get(route('stagiaire.parcours', $enrollment))
                ->assertOk()
                ->assertSee('En retard');
        } finally {
            Carbon::setTestNow();
        }
    }
}
