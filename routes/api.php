<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class,'register']);
Route::post('login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('logout', [AuthController::class,'logout']);

    // Admin only team & user assignment
    Route::middleware('role:admin')->group(function(){
        Route::post('teams', [TeamController::class,'store']);
        Route::post('teams/assign', [TeamController::class,'assignUser']);
        Route::post('users/create', [UserController::class,'store']);
    });

    // Tasks - different rights handled by policies
    Route::get('tasks', [TaskController::class,'index']);               // admin: all, manager: team, user: own
    Route::post('tasks', [TaskController::class,'store']);             // admin & manager
    Route::put('tasks/{task}', [TaskController::class,'update']);      // admin & manager (per policy)
    Route::patch('tasks/{task}/status', [TaskController::class,'updateStatus']); // user updates own status
    Route::delete('tasks/{task}', [TaskController::class,'destroy']);  // admin only

    // Notifications
    Route::get('notifications', [NotificationController::class,'index']);
    Route::post('notifications/read/{id?}', [NotificationController::class,'markAsRead']);
});
