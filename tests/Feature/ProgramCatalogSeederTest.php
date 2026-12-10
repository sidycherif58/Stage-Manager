<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ProgramCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_requested_programs_are_seeded_once_and_shown_in_admin_workspace(): void
    {
        $this->seed(ProgramCatalogSeeder::class);
        $this->seed(ProgramCatalogSeeder::class);

        $titles = [
            'Développement web',
            'Développement mobile',
            'Design graphique',
            'UI/UX Design',
            'Marketing digital',
            'Informatique et réseaux',
            'Intelligence artificielle',
            'Data Science',
            'Community Management',
        ];

        $this->assertDatabaseCount('programs', count($titles));

        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get(route('admin.programs.index'));
        $response->assertOk();

        foreach ($titles as $title) {
            $response->assertSee($title);
        }
    }
}
