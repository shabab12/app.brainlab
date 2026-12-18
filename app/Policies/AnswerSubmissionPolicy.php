<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class AnswerSubmissionPolicy
{
    use HandlesAuthorization;


    public function viewAny(): bool
    {
        if (Auth::user()->role == 'super_admin' || Auth::user()->role == 'counselor' || Auth::user()->role == 'team_owner') {
            return true;
        }
        return false;
    }

    public function view(): bool
    {
        return Auth::user()->role == 'super_admin' || Auth::user()->role == 'counselor' || Auth::user()->role == 'team_owner';
    }

    public function create(): bool
    {
        return false;
    }

    public function update(): bool
    {
        return Auth::user()->role == 'super_admin';
    }

    public function delete(): bool
    {
        return Auth::user()->role == 'super_admin';
    }
}
