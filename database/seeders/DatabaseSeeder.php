<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Administrateur',
                'email' => 'admin@test.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Encadrant Test',
                'email' => 'encadrant@test.com',
                'role' => 'encadrant',
            ],
            [
                'name' => 'Stagiaire Test',
                'email' => 'stagiaire@test.com',
                'role' => 'stagiaire',
            ],
        ];

        User::whereIn('email', [
            'admin@stage-manager.test',
            'encadrant@stage-manager.test',
            'stagiaire@stage-manager.test',
        ])->delete();

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'role' => $account['role'],
                    'status' => 'actif',
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->call(ProgramCatalogSeeder::class);
        $this->call(DemoStudentsSeeder::class);
    }
}
