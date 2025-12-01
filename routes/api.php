<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TodoController;
use App\Models\User;

Route::get('/health', fn() => ['status' => 'ok']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('todos', TodoController::class);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/users', function () {
            return User::select('id','name','email','role','created_at')->get();
        });

        Route::get('/admin/todos', function () {
            return \App\Models\Todo::with('user')->get();
        });

    });
});
