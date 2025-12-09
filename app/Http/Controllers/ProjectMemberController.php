<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionIdParam;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\Project\ProjectResource;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

class ProjectMemberController extends Controller
{
    public function __construct()
    {
        $this->middleware(SetPermissionIdParam::class);
    }
    public function index(Project $project)
    {
        Gate::authorize('listMembers', Project::class);
        $members = $project->members;
        return UserResource::collection($members);
    }
    public function show(Project $project, User $member)
    {
        Gate::authorize('showMember', [$project, $member]);
        return UserResource::make($member);
    }
    public function destroy(Project $project, User $member)
    {
        Gate::authorize('removeMember', [$project, $member]);
        $member->projects()->detach($project);
        $member->roles()->detach($member);
        return UserResource::make($member)->additional(["message" => "Member successfully removed"]);
    }
    public function referral(Project $project)
    {
        Gate::authorize('addMember', $project);
        $url = URL::temporarySignedRoute('join', now()->addHour(12), ['project' => $project]);
        return ProjectResource::make($project)->additional(["referral url" => $url]);
    }

    public function join(Project $project)
    {
        $user = auth()->user();
        Gate::authorize('joinMember', $project);
        $user->projects()->attach($project->id);
        $user->assignRole('member');
        return ProjectResource::make($project)->additional(["message" => "You joined to this Project."]);
    }
}
