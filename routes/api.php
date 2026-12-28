<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/auth')->controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login')->middleware('throttle:5,1');

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', 'me');
        Route::post('/refresh', 'refresh');
        Route::post('/logout', 'logout');
    });
});

Route::prefix('v1')->group(function () {
    Route::get('/categories', [App\Http\Controllers\Api\PostController::class, 'categories']);
    Route::get('/posts', [App\Http\Controllers\Api\PostController::class, 'index']);
    Route::get('/posts/{post}', [App\Http\Controllers\Api\PostController::class, 'show'])->whereNumber('post');

    Route::middleware('auth:api')->group(function () {
        Route::post('/posts', [App\Http\Controllers\Api\PostController::class, 'store']);
        Route::match(['put', 'patch'], '/posts/{post}', [App\Http\Controllers\Api\PostController::class, 'update']);
        Route::delete('/posts/{post}', [App\Http\Controllers\Api\PostController::class, 'destroy']);
        Route::post('/posts/{post}/comments', [App\Http\Controllers\Api\CommentController::class, 'store']);
        Route::delete('/comments/{comment}', [App\Http\Controllers\Api\CommentController::class, 'destroy']);
    });
});
