<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use Database\Seeders\DemoStudentsSeeder;
use Database\Seeders\ProgramCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoStudentsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_seven_students_with_password_and_distinct_programs_idempotently(): void
    {
        $this->seed(ProgramCatalogSeeder::class);
        $this->seed(DemoStudentsSeeder::class);
        $this->seed(DemoStudentsSeeder::class);

        $students = User::where('role', 'stagiaire')->with('enrollments.program')->get();

        $this->assertCount(7, $students);
        $this->assertDatabaseCount('enrollments', 7);
        $this->assertSame(
            7,
            $students->pluck('enrollments.0.program_id')->unique()->count()
        );

        foreach ($students as $student) {
            $this->assertTrue(Hash::check('password', $student->password));
            $this->assertSame('actif', $student->status);
            $this->assertCount(1, $student->enrollments);
            $this->assertSame('en_cours', $student->enrollments->first()->status);
        }
    }
}
