<?php

use App\Http\Controllers\TaskMemberController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectMemberController;

Route::prefix('project-members')->middleware('auth:api')->group(function () {
    Route::get('', [ProjectMemberController::class, 'index']);
    Route::get('/{member}', [ProjectMemberController::class, 'show']);
    Route::delete('/{member}', [ProjectMemberController::class, 'destroy']);

    Route::get('referral/{project}', [ProjectMemberController::class, 'referral']);
    Route::post('join/{project}', [ProjectMemberController::class, 'join'])
        ->name('join')
        ->middleware('signed');
});


Route::prefix('task-members')->middleware('auth:api')->group(function () {
    Route::get('', [TaskMemberController::class, 'index']);
    Route::get('{member}', [TaskMemberController::class, 'show']);
    Route::post('', [TaskMemberController::class, 'store']);
    Route::delete('{member}', [TaskMemberController::class, 'destroy']);
});
