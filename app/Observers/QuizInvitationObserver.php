<?php

namespace App\Observers;

use App\Models\Invitation;
use App\Models\QuizInvitation;
use App\Models\User;
use App\Notifications\QuizInvitationNotification;
use Illuminate\Support\Facades\Auth;

class QuizInvitationObserver
{
    public function created(QuizInvitation $quizInvitation)
    {
        if (is_null($quizInvitation->counselor_id)) {
            $quizInvitation->counselor_id = Auth::id();
            $quizInvitation->save();
        }

        $user = User::where('email' , $quizInvitation->email)->first();
        $invitation = Invitation::where('email' , $quizInvitation->email)->first();
        if(!is_null($user)){
            $user->notify(new QuizInvitationNotification($quizInvitation->email_content , $quizInvitation->email_subject));
        }
        else if(!is_null($invitation)){
            $invitation->notify(new QuizInvitationNotification($quizInvitation->email_content , $quizInvitation->email_subject));
        }
        else{
            $invitation = Invitation::create([
                'email' => $quizInvitation->email,
                'role' => 'student',
                'team_id' => $quizInvitation->counselor->team_id,
            ]);

            $invitation->notify(new QuizInvitationNotification($quizInvitation->email_content , $quizInvitation->email_subject , $invitation->link));
        }
        if($quizInvitation->now == 1){
            $quizInvitation->sent_at = now();
            $quizInvitation->save();
        }

        if ($quizInvitation->counselor_id == null && Auth::user()->role == 'counselor') {
            $quizInvitation->counselor_id = Auth::id();
            $quizInvitation->save();
        }
    }
}
