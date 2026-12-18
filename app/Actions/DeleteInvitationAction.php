<?php

namespace App\Actions;

use App\Models\Invitation;
use App\Models\User;

class DeleteInvitationAction
{
    public function __invoke(User $user)
    {
        $invitation = Invitation::where('email', $user->email)->get()->first();
        if ($invitation == null) {
            return;
        }
        $invitation->delete();
    }
}
