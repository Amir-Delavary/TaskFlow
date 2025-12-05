<?php

use App\Http\Controllers\TrashTaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('trash')->group(function () {
    Route::get('/', [TrashTaskController::class, 'index']);
    Route::get('/{id}', [TrashTaskController::class, 'show']);
    Route::post('/{id}', [TrashTaskController::class, 'restore']);
    Route::delete('/{id}', [TrashTaskController::class, 'forceDelete']);
});
