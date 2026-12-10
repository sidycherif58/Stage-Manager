<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoStudentsSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Sidy', 'email' => 'Sidy@gmail.com', 'program' => 'Développement web'],
            ['name' => 'Fatou', 'email' => 'Fatou@gmail.com', 'program' => 'Développement mobile'],
            ['name' => 'Ibrahima', 'email' => 'Ibrahima@gmail.com', 'program' => 'Design graphique'],
            ['name' => 'Aminata', 'email' => 'Aminata@gmail.com', 'program' => 'UI/UX Design'],
            ['name' => 'Ousmane', 'email' => 'Ousmane@gmail.com', 'program' => 'Marketing digital'],
            ['name' => 'Mariama', 'email' => 'Mariama@gmail.com', 'program' => 'Informatique et réseaux'],
            ['name' => 'Cheikh', 'email' => 'Cheikh@gmail.com', 'program' => 'Intelligence artificielle'],
        ];

        foreach ($students as $studentData) {
            $program = Program::where('title', $studentData['program'])->firstOrFail();
            $student = User::updateOrCreate(
                ['email' => $studentData['email']],
                [
                    'name' => $studentData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'stagiaire',
                    'status' => 'actif',
                ]
            );
            $enrollment = Enrollment::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'program_id' => $program->id,
                ],
                [
                    'start_date' => today()->toDateString(),
                    'status' => 'en_cours',
                ]
            );

            $enrollment->tasks()->syncWithoutDetaching($program->tasks()->pluck('tasks.id')->all());
        }
    }
}
