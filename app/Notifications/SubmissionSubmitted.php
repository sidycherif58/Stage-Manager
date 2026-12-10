<?php

namespace App\Notifications;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SubmissionSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Submission $submission)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->submission->loadMissing(['enrollment.student', 'task']);

        return (new MailMessage)
            ->subject('Nouveau livrable soumis - Stage Manager')
            ->greeting('Bonjour '.$notifiable->name.',')
            ->line($this->submission->enrollment->student->name.' a soumis une nouvelle version pour « '.$this->submission->task->title.' ».')
            ->action('Consulter les livrables', url('/evaluations/soumissions'))
            ->line('Merci de consulter et de traiter cette soumission.');
    }

    public function toDatabase(object $notifiable): array
    {
        $this->submission->loadMissing(['enrollment.student', 'task']);

        return [
            'title' => 'Nouveau livrable soumis',
            'message' => $this->submission->enrollment->student->name.' a soumis '.$this->submission->task->title.'.',
            'submission_id' => $this->submission->id,
        ];
    }
}
