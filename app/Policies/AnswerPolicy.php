<?php

namespace App\Policies;

use App\Models\Answer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnswerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'counselor' || $user->role == 'team_owner';
    }

    public function view(User $user): bool
    {
        return $user->role == 'super_admin';
    }

    public function create(User $user): bool
    {
        return $user->role == 'super_admin';
    }

    public function update(User $user): bool
    {
        return $user->role == 'super_admin';
    }

    public function delete(User $user): bool
    {
        return $user->role == 'super_admin';
    }
}
