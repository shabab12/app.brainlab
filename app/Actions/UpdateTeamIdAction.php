<?php

namespace App\Actions;

use App\Models\Team;
use App\Models\User;

class UpdateTeamIdAction
{
    /**
     * @param Team $team
     * @param User $user
     * @return Team
     */
    public function __invoke(Team $team, User $user): Team
    {
        $team->owner_id = $user->id;
        $team->save();
        return $team;
    }
}
