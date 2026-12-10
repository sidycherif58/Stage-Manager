<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinalEvaluationTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_save_final_evaluation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Développement web',
            'domain' => 'dev_web',
            'level' => 'debutant',
            'duration_value' => 1,
            'duration_unit' => 'mois',
            'status' => 'actif',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => now()->subMonth(),
            'status' => 'terminee',
        ]);

        $this->actingAs($admin)
            ->patch(route('reviews.final.update', $enrollment), [
                'final_score' => 16.5,
                'final_comment' => 'Très bon travail.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'final_score' => 16.5,
            'final_comment' => 'Très bon travail.',
            'evaluated_by' => $admin->id,
        ]);
    }

    public function test_supervisor_can_manage_final_evaluations_only_for_assigned_enrollments(): void
    {
        $supervisor = User::factory()->create(['role' => 'encadrant']);
        $student = User::factory()->create(['role' => 'stagiaire']);
        $otherStudent = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Développement web',
            'domain' => 'dev_web',
            'level' => 'debutant',
        ]);
        $assignedEnrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'supervisor_id' => $supervisor->id,
            'start_date' => today()->toDateString(),
        ]);
        $otherEnrollment = Enrollment::create([
            'student_id' => $otherStudent->id,
            'program_id' => $program->id,
            'start_date' => today()->toDateString(),
        ]);

        $this->actingAs($supervisor)
            ->get(route('reviews.final.edit', $assignedEnrollment))
            ->assertOk();

        $this->patch(route('reviews.final.update', $assignedEnrollment), [
            'final_score' => 17,
            'final_comment' => 'Très bon parcours.',
        ])->assertRedirect();

        $this->get(route('reviews.final.edit', $otherEnrollment))->assertNotFound();
        $this->patch(route('reviews.final.update', $otherEnrollment), [
            'final_score' => 20,
            'final_comment' => 'Non autorisé.',
        ])->assertNotFound();

        $this->assertDatabaseHas('enrollments', [
            'id' => $assignedEnrollment->id,
            'final_score' => 17,
            'evaluated_by' => $supervisor->id,
        ]);
        $this->assertDatabaseMissing('enrollments', [
            'id' => $otherEnrollment->id,
            'final_score' => 20,
        ]);
    }

    public function test_administrator_can_download_student_report(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Développement web',
            'domain' => 'dev_web',
            'level' => 'debutant',
            'duration_value' => 1,
            'duration_unit' => 'mois',
            'status' => 'actif',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => now()->subMonth(),
            'status' => 'terminee',
        ]);

        $this->actingAs($admin)
            ->get(route('reports.student', $enrollment))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_administrator_can_download_certificate_for_completed_enrollment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Développement web',
            'domain' => 'dev_web',
            'level' => 'debutant',
            'duration_value' => 1,
            'duration_unit' => 'mois',
            'status' => 'actif',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => now()->subMonth(),
            'actual_end_date' => now(),
            'status' => 'terminee',
        ]);

        $this->actingAs($admin)
            ->get(route('reports.certificate', $enrollment))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_student_cannot_download_another_student_report(): void
    {
        $student = User::factory()->create(['role' => 'stagiaire']);
        $otherStudent = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Développement web',
            'domain' => 'dev_web',
            'level' => 'debutant',
            'duration_value' => 1,
            'duration_unit' => 'mois',
            'status' => 'actif',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $otherStudent->id,
            'program_id' => $program->id,
            'start_date' => now()->subMonth(),
            'status' => 'en_cours',
        ]);

        $this->actingAs($student)
            ->get(route('reports.student', $enrollment))
            ->assertNotFound();
    }
}
