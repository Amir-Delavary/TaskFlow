<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionID;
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
        $this->middleware(SetPermissionID::class);
    }
    public function index(Request $request)
    {
        Gate::authorize('listMembers', Project::class);
        $project_id = $request->header('X-Project-ID');
        $project = Project::findOrFail($project_id);
        $members = $project->members;
        return UserResource::collection($members);
    }
    public function show(Request $request, User $member)
    {
        Gate::authorize('showMember', [Project::class, $member]);
        return UserResource::make($member);
    }
    public function destroy(Request $request, User $member)
    {
        Gate::authorize('removeMember', [Project::class, $member]);
        $project_id = $request->header('X-Project-ID');
        $member->projects()->detach($project_id);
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
