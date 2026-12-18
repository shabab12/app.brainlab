<?php

namespace App\Observers;

use App\Actions\InviteTeamOwnerAction;
use App\Models\Team;

class TeamObserver
{
    public function created(Team $team)
    {
        (new InviteTeamOwnerAction())->invite($team);
    }
}
