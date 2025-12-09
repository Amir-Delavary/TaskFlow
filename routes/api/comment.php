<?php

use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tasks.comments', CommentController::class)->middleware('auth:api');
