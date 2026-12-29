<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, User $admin): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, User $admin): bool
    {
        return $user->is($admin)
            || ($user->isSuperAdmin() && ! $admin->isSuperAdmin());
    }

    public function delete(User $user, User $admin): bool
    {
        return $user->isSuperAdmin()
            && $user->isNot($admin)
            && ! $admin->isSuperAdmin();
    }

    public function promote(User $user, User $admin): bool
    {
        return $user->isSuperAdmin()
        && ! $admin->isSuperAdmin()
        && $user->isNot($admin);
    }

    public function demote(User $user, User $admin): bool
    {
        return $user->isSuperAdmin()
        && $admin->isSuperAdmin()
        && $user->isNot($admin);
    }

    public function resetPassword(User $user, User $admin): bool
    {
        return $user->isSuperAdmin()
            && $user->isNot($admin)
            && ! $admin->isSuperAdmin();
    }
}
