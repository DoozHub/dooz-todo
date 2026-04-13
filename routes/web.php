<?php

use Dooz\Todo\Http\Controllers\TodoWebController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'resolve.tenant'])->group(function () {
    Route::get('/dooz-todo', [TodoWebController::class, 'index'])->name('dooz-todo.index');
    Route::get('/dooz-todo/create', [TodoWebController::class, 'create'])->name('dooz-todo.create');
    Route::post('/dooz-todo', [TodoWebController::class, 'store'])->name('dooz-todo.store');
    Route::get('/dooz-todo/{id}/edit', [TodoWebController::class, 'edit'])->name('dooz-todo.edit');
    Route::put('/dooz-todo/{id}', [TodoWebController::class, 'update'])->name('dooz-todo.update');
    Route::delete('/dooz-todo/{id}', [TodoWebController::class, 'destroy'])->name('dooz-todo.destroy');
    Route::post('/dooz-todo/{id}/toggle', [TodoWebController::class, 'toggleComplete'])->name('dooz-todo.toggle');
});
