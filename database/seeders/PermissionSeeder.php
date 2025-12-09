<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = Role::create(['name' => 'Super Admin', 'project_id' => null]);
        $admin = Role::create(['name' => 'admin', 'project_id' => null]);
        $members = Role::create(['name' => 'member', 'project_id' => null]);

        collect([
            'viewAny project',
            'view project',
            'create project',
            'update project',
            'delete project',
        ])->each(function ($permission) {Permission::create(['name' => $permission]);});
        collect([
            'viewAny member',
            'view member',
            'create member',
            'delete member',
        ])->each(function ($permission) {Permission::create(['name' => $permission]);});
        collect([
            'viewAny assignees',
            'view assignees',
            'assign member',
            'unassign member',
        ])->each(function ($permission) {Permission::create(['name' => $permission]);});
        collect([
            'viewAny task',
            'view task',
            'create task',
            'update task',
            'delete task',
            'done task'
        ])->each(function ($permission) {Permission::create(['name' => $permission]);});

        Permission::create(["name" => "show permission"]);
        Permission::create(["name" => "change permission"]);
        Permission::create(["name" => "Trash Task"]);

        $admin->givePermissionTo(Permission::all());
        $members->givePermissionTo(['viewAny project', 'view project',
            'viewAny task','view task', 'done task',
            'viewAny assignees', 'view assignees',
            'viewAny member', 'view member',]);
    }
}
