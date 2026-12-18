<?php

namespace App\Actions;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AssignTeamIdToUserAction
{
    /**
     * @param Team $team
     * @param User $user
     * @return User
     */
    public function __invoke(Team $team, User $user): User
    {
        $user->team_id = $team->id;
        $user->save();
        return $user;
    }
}
