<?php

namespace App\Actions;

use App\Models\Invitation;
use App\Models\Team;

class InviteTeamOwnerAction
{
    /**
     * @param Team $team
     * @return void
     */
    public function invite(Team $team): void
    {
        $invitation = Invitation::create([
            'email' => $team->owner_email,
            'team_id' => $team->id
        ]);
        $invitation->role = 'team_owner';
        $invitation->generateInvitationToken();
        $invitation->save();
    }
}
