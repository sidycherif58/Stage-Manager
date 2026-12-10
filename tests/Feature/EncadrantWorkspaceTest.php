<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\ProgramModule;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EncadrantWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_progress_for_latest_submissions_on_assigned_tasks(): void
    {
        $supervisor = User::factory()->create(['role' => 'encadrant']);
        $student = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Développement web',
            'domain' => 'dev_web',
            'level' => 'debutant',
        ]);
        $module = ProgramModule::create([
            'program_id' => $program->id,
            'title' => 'Module 1',
        ]);
        $taskReturnedForCorrection = Task::create([
            'program_module_id' => $module->id,
            'title' => 'Tâche à corriger',
        ]);
        $validatedTask = Task::create([
            'program_module_id' => $module->id,
            'title' => 'Tâche validée',
        ]);
        $unassignedTask = Task::create([
            'program_module_id' => $module->id,
            'title' => 'Tâche non attribuée',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'supervisor_id' => $supervisor->id,
            'start_date' => today()->toDateString(),
        ]);
        $enrollment->tasks()->sync([$taskReturnedForCorrection->id, $validatedTask->id]);

        Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $taskReturnedForCorrection->id,
            'version_number' => 1,
            'status' => 'validee',
            'submitted_at' => now()->subMinute(),
        ]);
        Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $taskReturnedForCorrection->id,
            'version_number' => 2,
            'status' => 'a_corriger',
            'submitted_at' => now(),
        ]);
        Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $validatedTask->id,
            'version_number' => 1,
            'status' => 'validee',
            'submitted_at' => now(),
        ]);
        Submission::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $unassignedTask->id,
            'version_number' => 1,
            'status' => 'validee',
            'submitted_at' => now(),
        ]);

        $this->actingAs($supervisor)
            ->get(route('encadrant.dashboard'))
            ->assertOk()
            ->assertSee('1 / 2 tâches validées')
            ->assertSee('50%')
            ->assertSee(route('reviews.final.edit', $enrollment), false)
            ->assertSee(route('reviews.index', ['student_id' => $student->id]), false);
    }
}
