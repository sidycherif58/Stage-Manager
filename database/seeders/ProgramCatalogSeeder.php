<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['title' => 'Développement web', 'domain' => 'dev_web'],
            ['title' => 'Développement mobile', 'domain' => 'dev_mobile'],
            ['title' => 'Design graphique', 'domain' => 'design'],
            ['title' => 'UI/UX Design', 'domain' => 'ui_ux'],
            ['title' => 'Marketing digital', 'domain' => 'marketing'],
            ['title' => 'Informatique et réseaux', 'domain' => 'reseaux'],
            ['title' => 'Intelligence artificielle', 'domain' => 'ia'],
            ['title' => 'Data Science', 'domain' => 'data'],
            ['title' => 'Community Management', 'domain' => 'community'],
        ];

        foreach ($programs as $program) {
            Program::firstOrCreate(
                ['title' => $program['title'], 'domain' => $program['domain']],
                [
                    'level' => 'debutant',
                    'duration_value' => 1,
                    'duration_unit' => 'semaines',
                    'status' => 'actif',
                ]
            );
        }
    }
}
