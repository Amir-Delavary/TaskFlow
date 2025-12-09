<?php

namespace App\Providers;

use App\Http\Middleware\SetPermissionIdParam;
use App\Policies\PermissionPolicy;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Foundation\Http\Kernel;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Permission::class, PermissionPolicy::class);
        /** @var Kernel $kernel */
        $kernel = app()->make(Kernel::class);

        $kernel->addToMiddlewarePriorityBefore(
            SetPermissionIdParam::class,
            SubstituteBindings::class,
        );
    }
}
