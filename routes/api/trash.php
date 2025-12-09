<?php

use App\Http\Controllers\TrashTaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('projects/{project}/trash')->middleware('auth:api')->group(function () {
    Route::get('', [TrashTaskController::class, 'index']);
    Route::get('{task_id}', [TrashTaskController::class, 'show']);
    Route::post('{task_id}', [TrashTaskController::class, 'restore']);
    Route::delete('{task_id}', [TrashTaskController::class, 'forceDelete']);
});
