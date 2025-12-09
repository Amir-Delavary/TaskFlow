<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionIdParam;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\PermissionResource;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct(Request $request)
    {
        $this->middleware(SetPermissionIdParam::class)->except('allowedPermission');
    }

    public function allowedPermission()
    {
        $permissions = Permission::all();
        return PermissionResource::collection($permissions);
    }
    public function index(Project $project, User $member)
    {
        Gate::authorize('showPermission', [Permission::class, $member]);
        $permissions = $member->getAllPermissions();
        return PermissionResource::collection($permissions);
    }
    public function store(Request $request, Project $project, User $member)
    {
        $validated = $request->validate([
            'permission_ids' => 'required|array|exists:permissions,id',
        ]);
        Gate::authorize('changePermission', [Permission::class, $member]);
        foreach ($validated['permission_ids'] as $permission_id) {
            $permission = Permission::findById($permission_id);
            $member->givePermissionTo($permission);
        }
        return UserResource::make($member)->additional(["message" => "Permissions added successfully"]);
    }
    public function destroy(Request $request, Project $project, User $member)
    {
        $validated = $request->validate([
            'permission_ids' => 'required|array|exists:permissions,id',
        ]);
        Gate::authorize('changePermission', [Permission::class, $member]);
        foreach ($validated['permission_ids'] as $permission_id) {
            $permission = Permission::findById($permission_id);
            $member->revokePermissionTo($permission);
        }
        return UserResource::make($member)->additional(["message" => "Permissions removed successfully"]);
    }
}
