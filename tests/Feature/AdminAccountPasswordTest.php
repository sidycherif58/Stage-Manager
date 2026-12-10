<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_supervisor_management_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.supervisors.index'))
            ->assertOk()
            ->assertSee('Encadrants')
            ->assertSee('Nouvel encadrant');

        $this->get(route('admin.supervisors.create'))
            ->assertOk()
            ->assertSee('Le mot de passe initial du compte sera')
            ->assertSee('password');
    }

    public function test_admin_created_student_can_log_in_with_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.students.store'), [
                'name' => 'Stagiaire Exemple',
                'email' => 'stagiaire-exemple@example.com',
            ])
            ->assertRedirect(route('admin.students.index'))
            ->assertSessionHas('temp_password', 'password');

        $student = User::where('email', 'stagiaire-exemple@example.com')->firstOrFail();
        $this->assertSame('stagiaire', $student->role);
        $this->assertTrue(Hash::check('password', $student->password));

        $this->post(route('logout'));
        $this->post(route('login'), [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_can_reset_a_student_password_to_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'stagiaire',
            'password' => Hash::make('previous-password'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.students.password', $student))
            ->assertRedirect(route('admin.students.index'))
            ->assertSessionHas('temp_password', 'password');

        $this->assertTrue(Hash::check('password', $student->fresh()->password));
    }

    public function test_admin_created_supervisor_can_log_in_with_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.supervisors.store'), [
                'name' => 'Encadrant Exemple',
                'email' => 'encadrant-exemple@example.com',
            ])
            ->assertRedirect(route('admin.supervisors.index'))
            ->assertSessionHas('temp_password', 'password');

        $supervisor = User::where('email', 'encadrant-exemple@example.com')->firstOrFail();
        $this->assertSame('encadrant', $supervisor->role);
        $this->assertTrue(Hash::check('password', $supervisor->password));

        $this->post(route('logout'));
        $this->post(route('login'), [
            'email' => $supervisor->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($supervisor);
    }

    public function test_admin_can_reset_a_supervisor_password_to_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $supervisor = User::factory()->create([
            'role' => 'encadrant',
            'password' => Hash::make('previous-password'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.supervisors.password', $supervisor))
            ->assertRedirect(route('admin.supervisors.index'))
            ->assertSessionHas('temp_password', 'password');

        $this->assertTrue(Hash::check('password', $supervisor->fresh()->password));
    }
}
