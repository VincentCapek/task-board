<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TaskBulkController;
use App\Http\Controllers\TaskController;

Route::redirect('/', '/tasks');

Route::prefix('tasks')->name('tasks.')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->name('index');
    Route::get('/board', [TaskController::class, 'board'])->name('board');
    Route::get('/create', [TaskController::class, 'create'])->name('create');
    Route::post('/', [TaskController::class, 'store'])->name('store');
    Route::get('/{task}/edit', [TaskController::class, 'edit'])->name('edit');
    Route::put('/{task}', [TaskController::class, 'update'])->name('update');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('destroy');
    Route::patch('/{task}/status', [TaskController::class, 'updateStatus'])->name('status');

    Route::delete('/bulk', [TaskBulkController::class, 'destroy'])->name('bulk.destroy');
    Route::patch('/bulk/status', [TaskBulkController::class, 'updateStatus'])->name('bulk.status');
    Route::patch('/bulk/priority', [TaskBulkController::class, 'updatePriority'])->name('bulk.priority');
});

Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
