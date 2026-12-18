<?php

namespace App\Notifications;

use App\Contracts\LoggingNotification;
use App\Models\Quiz;
use App\Models\QuizReport;
use App\Notifications\Channels\LogChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Spatie\Browsershot\Browsershot;

class ViewResultsNotification extends Notification implements ShouldQueue, LoggingNotification
{
    use Queueable;

    protected Quiz $quiz;
    /**
     * @var \App\Models\QuizReport
     */
    private QuizReport $report;

    public function __construct(Quiz $quiz, QuizReport $report)
    {
        $this->quiz = $quiz;
        $this->report = $report;
    }

    public function via($notifiable): array
    {
        return ['mail', LogChannel::class];
    }


    public function toMail($notifiable): MailMessage
    {
        $file = Storage::path("/report-{$this->report->id}.pdf");

        Browsershot::url(url(\Illuminate\Support\Facades\URL::signedRoute('quiz.report.show', $this->report, now()->addMinutes(10), false)))->savePdf($file);

        return (new MailMessage)
            ->greeting('أهلاً')
            ->line('الأن يمكنك معاينة نتيجة المقياس '.$this->quiz->name)
            ->action('معاينة', url('/reports'))
            ->attach($file);
    }


    public function toLog($notifiable): array
    {
        return [
            'to' => $notifiable,
            'notification' => self::class,
            'quiz' => $this->quiz->name,
        ];
    }
}
