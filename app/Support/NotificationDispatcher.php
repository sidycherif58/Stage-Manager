<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Notifications\Notification;

class NotificationDispatcher
{
    public static function send(User $recipient, Notification $notification): void
    {
        $recipient->notifyNow($notification, ['database']);
        $recipient->notify($notification);
    }
}
