<?php

use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\Route;

Route::get('allowed-permissions', [PermissionController::class, 'allowedPermission'])
    ->middleware('auth:api');

Route::prefix('projects/{project}/members/{member}/permissions')->middleware('auth:api')->group(function () {
    Route::get('', [PermissionController::class, 'index']);
    Route::post('', [PermissionController::class, 'store']);
    Route::delete('', [PermissionController::class, 'destroy']);
});
