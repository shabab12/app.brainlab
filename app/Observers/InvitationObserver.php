<?php

namespace App\Observers;

use App\Models\Invitation;
use App\Models\QuizInvitation;
use App\Notifications\InvitationNotification;

class InvitationObserver
{
    public function created(Invitation $invitation)
    {
        $invitation->generateInvitationToken();
        $invitation->save();

        if(!is_null(QuizInvitation::where('email' , $invitation->email)->first())){
            $invitation->notify(new InvitationNotification());
        }
    }
}
