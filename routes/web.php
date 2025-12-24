<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
//    Route::get('/dashboard', [DashboardController::class, 'index'])
//        ->name('dashboard');

    Route::resource('project', ProjectController::class);
    Route::get('/task/my-tasks', [TaskController::class, 'myTasks'])
        ->name('task.myTasks');
    Route::resource('task', TaskController::class);
    Route::resource('user', UserController::class);
});



Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashBoard\DashboardController::class, 'index'])
        ->name('dashboard');
    Route::resource('projects', \App\Http\Controllers\Project\ProjectController::class);
    Route::get('tasks/my-tasks', [\App\Http\Controllers\Task\TaskController::class, 'myTasks'])->name('tasks.myTasks');
    Route::resource('tasks', \App\Http\Controllers\Task\TaskController::class);
    Route::resource('users', \App\Http\Controllers\User\UserController::class);
});











Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
