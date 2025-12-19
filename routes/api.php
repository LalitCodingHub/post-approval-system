<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::post('/posts/{id}/approve', [PostController::class, 'approve']);
    Route::post('/posts/{id}/reject', [PostController::class, 'reject']);
    Route::post('/posts/delete/{id}', [PostController::class, 'destroy']);
});