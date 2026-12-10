<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceRenderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_places_the_training_photo_with_intro_and_details_below(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('lg:grid-cols-2', false)
            ->assertSee('images/stage-manager-training.jpg')
            ->assertSeeInOrder([
                'Encadrez, suivez et valorisez chaque stage.',
                'Les informations essentielles, au même endroit',
                'Pour l’administration',
                'Pour les encadrants',
                'Pour les stagiaires',
                'Accompagnement et suivi pédagogique des stages.',
                'Tous droits réservés.',
            ]);
    }

    public function test_admin_workspace_and_management_pages_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'stagiaire']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Administration')
            ->assertSee('border-b-2 border-brand-300', false)
            ->assertSee('Stage Manager')
            ->assertSee('stage-manager-logo.png')
            ->assertSee('Déconnexion')
            ->assertSeeInOrder(['Stage Manager', 'Administration', 'Bienvenue'])
            ->assertSee('Suivre la progression des stagiaires');

        $this->get(route('admin.students.index'))
            ->assertOk()
            ->assertSee('Stagiaires')
            ->assertSee('+ Tâches');
        $this->get(route('admin.programs.index'))->assertOk()->assertSee('Programmes de formation');
        $this->get(route('admin.enrollments.index'))->assertOk()->assertSee('Inscriptions');
    }

    public function test_supervisor_workspace_uses_the_shared_design(): void
    {
        $supervisor = User::factory()->create(['role' => 'encadrant']);

        $this->actingAs($supervisor)
            ->get(route('encadrant.dashboard'))
            ->assertOk()
            ->assertSee('Espace encadrant')
            ->assertSee('border-b-2 border-brand-300', false)
            ->assertSee('Stage Manager')
            ->assertSee('stage-manager-logo.png');
    }

    public function test_student_workspace_uses_the_shared_design(): void
    {
        $student = User::factory()->create(['role' => 'stagiaire']);

        $this->actingAs($student)
            ->get(route('stagiaire.dashboard'))
            ->assertOk()
            ->assertSee('Mon espace')
            ->assertSee('border-b-2 border-brand-300', false)
            ->assertSee('Stage Manager')
            ->assertSee('stage-manager-logo.png');
    }
}
