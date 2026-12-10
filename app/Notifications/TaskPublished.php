<?php

namespace App\Notifications;

use App\Models\Enrollment;
use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskPublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private Task $task,
        private Enrollment $enrollment
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle tâche publiée - Stage Manager')
            ->greeting('Bonjour '.$notifiable->name.',')
            ->line('Une nouvelle tâche « '.$this->task->title.' » est disponible dans votre programme.')
            ->action('Consulter la tâche', $this->taskUrl())
            ->line('Consultez les consignes et la date limite depuis votre espace stagiaire.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Nouvelle tâche publiée',
            'message' => 'Une nouvelle tâche « '.$this->task->title.' » est disponible dans votre programme.',
            'task_id' => $this->task->id,
            'enrollment_id' => $this->enrollment->id,
            'url' => $this->taskUrl(),
        ];
    }

    private function taskUrl(): string
    {
        return route('stagiaire.tasks.show', [$this->enrollment, $this->task]);
    }
}
