<?php

use Dooz\Todo\Http\Controllers\TodoWebController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:api'])->prefix('todo')->group(function () {
    Route::get('/', [TodoWebController::class, 'index']);
    Route::post('/', [TodoWebController::class, 'store']);
    Route::get('/{id}', [TodoWebController::class, 'edit']);
    Route::put('/{id}', [TodoWebController::class, 'update']);
    Route::delete('/{id}', [TodoWebController::class, 'destroy']);
    Route::post('/{id}/toggle', [TodoWebController::class, 'toggleComplete']);
});
