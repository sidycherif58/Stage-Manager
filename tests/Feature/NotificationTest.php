<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\ProgramModule;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskPublished;
use App\Support\NotificationDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_view_and_mark_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $notificationId = (string) Str::uuid();

        $user->notifications()->create([
            'id' => $notificationId,
            'type' => 'TestNotification',
            'data' => [
                'title' => 'Information',
                'message' => 'Une nouvelle notification',
            ],
        ]);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Une nouvelle notification');

        $this->actingAs($user)
            ->patch(route('notifications.read', $notificationId))
            ->assertRedirect();

        $this->assertNotNull($user->notifications()->whereKey($notificationId)->first()->read_at);
    }

    public function test_database_notification_is_visible_without_a_queue_worker(): void
    {
        config(['queue.default' => 'database']);

        $student = User::factory()->create(['role' => 'stagiaire']);
        $program = Program::create([
            'title' => 'Développement Web',
            'domain' => 'dev_web',
            'level' => 'debutant',
        ]);
        $module = ProgramModule::create([
            'program_id' => $program->id,
            'title' => 'Module 1',
        ]);
        $task = Task::create([
            'program_module_id' => $module->id,
            'title' => 'Créer une page',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'program_id' => $program->id,
            'start_date' => today()->toDateString(),
        ]);

        NotificationDispatcher::send($student, new TaskPublished($task, $enrollment));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => TaskPublished::class,
        ]);
        $this->assertDatabaseCount('jobs', 1);

        $this->actingAs($student)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Une nouvelle tâche « Créer une page » est disponible dans votre programme.');
    }
}
