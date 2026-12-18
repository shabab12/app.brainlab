<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InvitationPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'team_owner';
    }

    public function view(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'team_owner';
    }

    public function create(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'counselor'|| $user->role == 'team_owner';
    }

    public function update(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'counselor'  || $user->role == 'team_owner';
    }

    public function delete(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'team_owner';
    }
}
