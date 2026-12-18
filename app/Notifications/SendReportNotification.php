<?php

namespace App\Notifications;

use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Notifications\Channels\LogChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class SendReportNotification extends Notification
{
    use Queueable;

    protected QuizSubmission $quizSubmission;
    public function __construct(QuizSubmission $quizSubmission)
    {
        $this->quizSubmission = $quizSubmission;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->greeting('أهلاً')
            ->line('الأن يمكنك معاينة نتيجة المقياس '.$this->quizSubmission->quiz->name)
            ->action('معاينة', url('/quiz-reports/' . $this->quizSubmission->quizReport->id));
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
