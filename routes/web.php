<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Tareas — requiere autenticación
Route::middleware('auth')->group(function () {

    // Todos los autenticados pueden ver tareas
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

    // Solo admin y editor pueden crear
    Route::get('/tasks/create', [TaskController::class, 'create'])
        ->middleware('can:crear tareas')->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])
        ->middleware('can:crear tareas')->name('tasks.store');

    // Solo admin y editor pueden editar
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->middleware('can:editar tareas')->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])
        ->middleware('can:editar tareas')->name('tasks.update');

    // Solo admin y editor pueden eliminar
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->middleware('can:eliminar tareas')->name('tasks.destroy');

    // Solo admin puede ver usuarios
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('can:ver usuarios')->name('users.index');
});