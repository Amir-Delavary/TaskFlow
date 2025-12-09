<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Permission;

class PermissionPolicy
{
    public function showPermission(User $user, User $member): bool
    {
        return $user->hasPermissionTo('show permission') and
            $member->hasAnyRole(['admin', 'member']);
    }

    public function changePermission(User $user, User $member): bool
    {
        return $user->hasPermissionTo('change permission') and
            $member->hasRole('member');
    }
}
