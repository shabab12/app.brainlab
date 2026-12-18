<?php

namespace App\Notifications;

use App\Contracts\LoggingNotification;
use App\Notifications\Channels\LogChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class QuizInvitationNotification extends Notification implements ShouldQueue, LoggingNotification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */

    private string $emailContent;
    private string $emailSubject;
    private  $link;


    public function __construct(string $emailContent , string $emailSubject , $link = null)
    {
        $this->emailContent = $emailContent;
        $this->emailSubject = $emailSubject;
        $this->link = $link;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable): array
    {
        return ['mail' , LogChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     *x
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        if (!is_null($this->link)) {
            return (new MailMessage)->greeting('اهلاً')
                ->subject(new HtmlString($this->emailSubject))
                ->line(new HtmlString($this->emailContent))
                ->action('تسجيل', $this->link);
        }
        return (new MailMessage)->greeting('اهلاً')
            ->subject(new HtmlString($this->emailSubject))
            ->line(new HtmlString($this->emailContent))
            ->action('تسجيل', 'brainlab.cc');
    }


    public function toLog($notifiable): array
    {
        return [
            'to' => $notifiable,
            'notification' => self::class,
            'emailContent' => $this->emailContent,
            'emailSubject' => $this->emailSubject
        ];
    }
}
