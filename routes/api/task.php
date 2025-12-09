<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tasks', TaskController::class)->middleware('auth:api');
Route::prefix('tasks/{task}')->middleware('auth:api')->group(function () {
    Route::post('done', [TaskController::class, 'doneTask']);
    Route::post('undone', [TaskController::class, 'undoneTask']);
});
