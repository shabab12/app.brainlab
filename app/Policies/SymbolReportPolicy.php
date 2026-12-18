<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SymbolReportPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'team_owner' || $user->role == 'counselor';
    }

    public function view(User $user): bool
    {
        return $user->role == 'super_admin' || $user->role == 'team_owner' || $user->role == 'counselor';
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
