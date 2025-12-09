<?php

use App\Http\Controllers\TaskAssigneesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectMemberController;

Route::prefix('projects/{project}')->middleware('auth:api')->group(function () {
    Route::get('members', [ProjectMemberController::class, 'index']);
    Route::get('members/{member}', [ProjectMemberController::class, 'show']);
    Route::delete('members/{member}', [ProjectMemberController::class, 'destroy']);

    Route::get('referral', [ProjectMemberController::class, 'referral']);
    Route::post('join', [ProjectMemberController::class, 'join'])
        ->name('join')
        ->middleware('signed');
});

Route::prefix('tasks/{task}/assignees')->middleware('auth:api')->group(function () {
    Route::get('', [TaskAssigneesController::class, 'index']);
    Route::post('', [TaskAssigneesController::class, 'store']);
    Route::get('{assigned}', [TaskAssigneesController::class, 'show']);
    Route::delete('{assigned}', [TaskAssigneesController::class, 'destroy']);
});
