<?php

namespace App\Jobs;

use App\Models\Quiz;
use App\Notifications\QuizInvitationNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class QuizInvitationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $quizInvitations = Quiz::all();

        foreach ($quizInvitations as $quizInvitation) {
            if ($quizInvitation->send_date <= now() && $quizInvitation->sent_at == null) {
                $quizInvitation->notify(new QuizInvitationNotification($quizInvitation->email_content , $quizInvitation->email_subject));
                $quizInvitation->sent_at = now();
                $quizInvitation->save();
            }
        }
    }
}
