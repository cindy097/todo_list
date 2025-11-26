<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TodoListController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;


// ==============================
// GUEST ROUTES (tidak butuh login)
// ==============================

// Login Page
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');


// Login Action
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

// Register Page
Route::get('/register', function () {
    return view('auth.register');
})->middleware('guest');

// Register Action
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');


// ==============================
// AUTH ROUTES (butuh login)
// ==============================
Route::middleware(['auth'])->group(function () {

    // DEFAULT ROUTE → redirect ke todolists
    Route::get('/', function () {
        return redirect()->route('todolists.index');
    });

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // CRUD TodoLists
    Route::resource('todolists', TodoListController::class);

    // CRUD Tasks (nested)
    Route::resource('todolists.tasks', TaskController::class);

    // Drag & Drop reorder (within column)
    Route::post('/todolists/{todolist}/tasks/reorder', 
        [TaskController::class, 'reorder'])
        ->name('tasks.reorder');

    // Drag & Drop Kanban (between columns)
    Route::post('/todolists/{todolist}/tasks/reorder-status', 
        [TaskController::class, 'reorderStatus']);
});
