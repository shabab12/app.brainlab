<?php

namespace App\Notifications;

use App\Contracts\LoggingNotification;
use App\Notifications\Channels\LogChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvitationNotification extends Notification implements ShouldQueue, LoggingNotification
{
    use Queueable;

    private string $emailSubject;

    public function __construct()
    {
        $this->emailSubject = 'لقد تم دعوتك لإستخدام براين لاب';
    }

    public function via($notifiable)
    {
        return ['mail', LogChannel::class];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->greeting('اهلاً')
            ->subject($this->emailSubject)
            ->line('لقد تم دعوتك لزيارة Brain Lab')
            ->line('')
            ->action('قبول الدعوة' , $notifiable->link);
    }

    public function toLog($notifiable): array
    {
        return [
            'to' => $notifiable,
            'notification' => self::class,
            'url' => $notifiable->link,
            'emailSubject' => $this->emailSubject,
        ];
    }
}
