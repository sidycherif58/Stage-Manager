<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\ProgramModule;
use App\Models\Task;
use App\Models\TaskProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTaskAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_assign_only_selected_program_tasks_to_a_student(): void
    {
        [$student, $enrollment, $firstTask, $secondTask, $otherProgramTask] = $this->createEnrollmentWithTasks();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.students.index'))
            ->assertOk()
            ->assertSee(route('admin.students.tasks.edit', $student), false)
            ->assertSee('+ Tâches');

        $this->actingAs($admin)
            ->get(route('admin.students.tasks.edit', $student))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee($firstTask->title)
            ->assertSee($secondTask->title)
            ->assertDontSee($otherProgramTask->title);

        $this->actingAs($admin)
            ->put(route('admin.students.tasks.update', [$student, $enrollment]), [
                'tasks' => [$secondTask->id],
            ])
            ->assertRedirect(route('admin.students.tasks.edit', $student))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('task_assignments', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $firstTask->id,
        ]);
        $this->assertDatabaseHas('task_assignments', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $secondTask->id,
        ]);

        $this->actingAs($student)
            ->get(route('stagiaire.parcours', $enrollment))
            ->assertOk()
            ->assertDontSee($firstTask->title)
            ->assertSee($secondTask->title)
            ->assertDontSee($otherProgramTask->title);

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $firstTask]))
            ->assertNotFound();

        $this->actingAs($student)
            ->get(route('stagiaire.tasks.show', [$enrollment, $secondTask]))
            ->assertOk();
    }

    public function test_admin_cannot_assign_task_outside_enrollment_program_or_another_students_enrollment(): void
    {
        [$student, $enrollment, $firstTask, , $otherProgramTask] = $this->createEnrollmentWithTasks();
        $otherStudent = User::factory()->create(['role' => 'stagiaire']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.students.tasks.update', [$student, $enrollment]), [
                'tasks' => [$otherProgramTask->id],
            ])
            ->assertSessionHasErrors('tasks');

        $this->actingAs($admin)
            ->put(route('admin.students.tasks.update', [$otherStudent, $enrollment]), [
                'tasks' => [$firstTask->id],
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('task_assignments', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $firstTask->id,
        ]);
    }

    public function test_started_task_cannot_be_unassigned(): void
    {
        [$student, $enrollment, $task] = $this->createEnrollmentWithTasks();
        TaskProgress::create([
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
            'started_at' => now(),
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.students.tasks.update', [$student, $enrollment]), [
                'tasks' => [],
            ])
            ->assertSessionHasErrors('tasks');

        $this->assertDatabaseHas('task_assignments', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $task->id,
        ]);
    }

    public function test_new_enrollment_starts_with_tasks_from_its_program(): void
    {
        [, , $firstTask, $secondTask, $otherProgramTask] = $this->createEnrollmentWithTasks();
        $student = User::factory()->create(['role' => 'stagiaire']);
        $admin = User::factory()->create(['role' => 'admin']);
        $programId = $firstTask->module->program_id;

        $this->actingAs($admin)
            ->post(route('admin.enrollments.store'), [
                'student_id' => $student->id,
                'program_id' => $programId,
                'start_date' => today()->toDateString(),
                'expected_end_date' => today()->addMonth()->toDateString(),
            ])
            ->assertRedirect(route('admin.enrollments.index'));

        $enrollment = Enrollment::where('student_id', $student->id)->firstOrFail();
        $this->assertEqualsCanonicalizing(
            [$firstTask->id, $secondTask->id],
            $enrollment->tasks()->pluck('tasks.id')->all()
        );
        $this->assertDatabaseMissing('task_assignments', [
            'enrollment_id' => $enrollment->id,
            'task_id' => $otherProgramTask->id,
        ]);
    }

    public function test_assignment_page_links_to_program_setup_when_there_are_no_tasks(): void
    {
        $student = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Programme sans tâches',
            'domain' => 'dev_web',
            'level' => 'debutant',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => today()->toDateString(),
            'status' => 'en_cours',
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.students.tasks.edit', $student))
            ->assertOk()
            ->assertSee('Ce programme n’a pas encore de tâches à attribuer.')
            ->assertSee(route('admin.programs.show', $program), false);

        $this->assertDatabaseCount('task_assignments', 0);
    }

    private function createEnrollmentWithTasks(): array
    {
        $student = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Programme principal',
            'domain' => 'dev_web',
            'level' => 'debutant',
            'status' => 'actif',
        ]);
        $module = ProgramModule::create([
            'program_id' => $program->id,
            'title' => 'Module principal',
            'position' => 1,
        ]);
        $firstTask = $module->tasks()->create(['title' => 'Tâche déjà affectée']);
        $secondTask = $module->tasks()->create(['title' => 'Tâche à affecter']);
        $otherProgram = Program::create([
            'title' => 'Autre programme',
            'domain' => 'design',
            'level' => 'debutant',
        ]);
        $otherModule = ProgramModule::create([
            'program_id' => $otherProgram->id,
            'title' => 'Autre module',
        ]);
        $otherProgramTask = $otherModule->tasks()->create(['title' => 'Tâche hors programme']);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => today()->toDateString(),
            'status' => 'en_cours',
        ]);
        $enrollment->tasks()->sync([$firstTask->id]);

        return [$student, $enrollment, $firstTask, $secondTask, $otherProgramTask];
    }
}
