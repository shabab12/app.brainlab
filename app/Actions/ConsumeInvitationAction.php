<?php

namespace App\Actions;

use App\Models\QuizInvitation;
use App\Models\Team;
use App\Models\User;

class ConsumeInvitationAction
{
    protected AssignTeamIdToUserAction $assignTeamIdToUserAction;
    protected UpdateTeamIdAction $updateTeamIdAction;
    protected DeleteInvitationAction $deleteInvitationAction;

    public function __construct(
        AssignTeamIdToUserAction $assignTeamIdToUserAction,
        UpdateTeamIdAction $updateTeamIdAction,
        DeleteInvitationAction $deleteInvitationAction
    ) {
        $this->assignTeamIdToUserAction = $assignTeamIdToUserAction;
        $this->updateTeamIdAction = $updateTeamIdAction;
        $this->deleteInvitationAction = $deleteInvitationAction;
    }

    public function __invoke(Team $team = null, User $user)
    {
        if (is_null($team)) {
            return;
        }

        $user = ($this->assignTeamIdToUserAction)($team, $user);

        if ($user->role == 'team_owner') {
            ($this->updateTeamIdAction)($team, $user);
        }

        $quizInvitation = QuizInvitation::where('email', $user->email)->first();

        if (! is_null($quizInvitation->counselor_id)) {
            $user->counselor()->associate($quizInvitation->counselor)->save();
        }

        ($this->deleteInvitationAction)($user);
    }
}
