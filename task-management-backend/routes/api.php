

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']); // only admin will use this

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Employee Management (admin only)
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::get('/employees/{id}', [EmployeeController::class, 'show']);
    Route::put('/employees/{id}', [EmployeeController::class, 'update']);
    Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);


     // Admin can view all tasks
    Route::get('/tasks', [TaskController::class, 'index']); // List all tasks

    // Admin or employee can view and manage their own tasks
    Route::get('/tasks/{id}', [TaskController::class, 'show']); // View task
    Route::put('/tasks/{id}', [TaskController::class, 'update']); // Update task (within 24 hours)

    // Only employee can create their own tasks
    Route::post('/tasks', [TaskController::class, 'store']); // Create task (only employees)

    // Admin can delete any task
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']); // Delete task (admin only)
});