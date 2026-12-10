<?php

namespace App\Notifications;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SubmissionReviewed extends Notification implements ShouldQueue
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
        $this->submission->loadMissing('task');
        $validated = $this->submission->status === 'validee';

        return (new MailMessage)
            ->subject(($validated ? 'Livrable validé' : 'Corrections demandées').' - Stage Manager')
            ->greeting('Bonjour '.$notifiable->name.',')
            ->line('Votre livrable pour « '.$this->submission->task->title.' » a été '.($validated ? 'validé.' : 'retourné pour correction.')
            )
            ->action('Voir mon parcours', url('/stagiaire'))
            ->when(! $validated && $this->submission->review_comment, fn (MailMessage $mail) =>
                $mail->line('Commentaire : '.$this->submission->review_comment)
            );
    }

    public function toDatabase(object $notifiable): array
    {
        $this->submission->loadMissing('task');

        return [
            'title' => $this->submission->status === 'validee'
                ? 'Livrable validé'
                : 'Corrections demandées',
            'message' => 'Votre livrable pour '.$this->submission->task->title.' a été traité.',
            'submission_id' => $this->submission->id,
            'status' => $this->submission->status,
        ];
    }
}
