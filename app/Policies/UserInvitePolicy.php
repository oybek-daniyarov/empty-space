<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\UserInvite;

class UserInvitePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user, UserInvite $invite): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, UserInvite $invite): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, UserInvite $invite): bool
    {
        return $user->is_admin && ! $invite->isAccepted();
    }

    public function restore(User $user, UserInvite $invite): bool
    {
        return $user->is_admin;
    }

    public function forceDelete(User $user, UserInvite $invite): bool
    {
        return $user->is_admin;
    }
}
