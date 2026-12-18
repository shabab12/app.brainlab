<?php

namespace App\Notifications\Channels;
use App\Contracts\LoggingNotification;
use Illuminate\Support\Facades\Auth;

class LogChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  LoggingNotification  $notification
     * @return void
     */
    public function send($notifiable, LoggingNotification $notification)
    {
        $properties = $notification->toLog($notifiable);

        activity()->by(Auth::user())
            ->withProperties($properties)
            ->log('Notification Sent');
    }
}
