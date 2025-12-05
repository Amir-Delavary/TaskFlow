<?php

namespace App\Policies;

use App\Http\Requests\Project\ProjectRequest;
use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{

    public function show(User $user, Project $project)
    {
        return $user->hasPermissionTo('view project');
    }

    public function update(User $user, Project $project)
    {
        return $user->hasPermissionTo( 'update project');
    }
    public function destroy(User $user, Project $project)
    {
        return $user->hasPermissionTo('delete project');
    }



    public function listMembers(User $user): bool
    {
        return $user->hasPermissionTo('viewAny member');
    }
    public function showMember(User $user, User $member): bool
    {
        return $user->hasPermissionTo('view member') and
            $member->projects()->where('project_id', getPermissionsTeamId())->exists();
    }
    public function removeMember(User $user, User $member): bool
    {
        return $user->hasPermissionTo('delete member') and
            $member->projects()->where('project_id', getPermissionsTeamId())->exists() and
            !($member->hasAnyRole("admin", "Super Admin"));
    }
    public function addMember(User $user, Project $project): bool
    {
        return $user->hasPermissionTo('create member');
    }

    public function joinMember(User $user, Project $project): bool
    {
        return !($user->projects()->where('project_id', $project->id)->exists());
    }
}
