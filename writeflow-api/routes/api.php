<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'user']);
    });

    // Public
    Route::get('/posts', [App\Http\Controllers\Api\V1\PostController::class, 'index']);
    Route::get('/posts/{slug}', [App\Http\Controllers\Api\V1\PostController::class, 'show']);
    Route::get('/categories', [App\Http\Controllers\Api\V1\CategoryController::class, 'index']);
    Route::get('/tags', [App\Http\Controllers\Api\V1\TagController::class, 'index']);

    // Protected
    Route::middleware('auth:sanctum')->group(function () {
        // Posts
        Route::post('/posts', [App\Http\Controllers\Api\V1\PostController::class, 'store']);
        Route::put('/posts/{id}', [App\Http\Controllers\Api\V1\PostController::class, 'update']);
        Route::delete('/posts/{id}', [App\Http\Controllers\Api\V1\PostController::class, 'destroy']);

        // Categories
        Route::get('/categories/{id}', [App\Http\Controllers\Api\V1\CategoryController::class, 'show']);
        Route::post('/categories', [App\Http\Controllers\Api\V1\CategoryController::class, 'store']);
        Route::put('/categories/{id}', [App\Http\Controllers\Api\V1\CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [App\Http\Controllers\Api\V1\CategoryController::class, 'destroy']);

        // Tags
        Route::get('/tags/{id}', [App\Http\Controllers\Api\V1\TagController::class, 'show']);
        Route::post('/tags', [App\Http\Controllers\Api\V1\TagController::class, 'store']);
        Route::put('/tags/{id}', [App\Http\Controllers\Api\V1\TagController::class, 'update']);
        Route::delete('/tags/{id}', [App\Http\Controllers\Api\V1\TagController::class, 'destroy']);

        // Users (Admin only for most, self-update allowed)
        Route::get('/users', [App\Http\Controllers\Api\V1\UserController::class, 'index']);
        Route::post('/users', [App\Http\Controllers\Api\V1\UserController::class, 'store']);
        Route::get('/users/{id}', [App\Http\Controllers\Api\V1\UserController::class, 'show']);
        Route::put('/users/{id}', [App\Http\Controllers\Api\V1\UserController::class, 'update']);
        Route::put('/users/{id}/password', [App\Http\Controllers\Api\V1\UserController::class, 'updatePassword']);
        Route::delete('/users/{id}', [App\Http\Controllers\Api\V1\UserController::class, 'destroy']);

        // Media
        Route::get('/media', [App\Http\Controllers\Api\V1\MediaController::class, 'index']);
        Route::post('/media', [App\Http\Controllers\Api\V1\MediaController::class, 'store']);
        Route::get('/media/{id}', [App\Http\Controllers\Api\V1\MediaController::class, 'show']);
        Route::delete('/media/{id}', [App\Http\Controllers\Api\V1\MediaController::class, 'destroy']);

        // Comments (moderation & delete)
        Route::get('/comments/moderate', [App\Http\Controllers\Api\V1\CommentController::class, 'moderate']);
        Route::put('/comments/{id}/status', [App\Http\Controllers\Api\V1\CommentController::class, 'updateStatus']);
        Route::delete('/comments/{id}', [App\Http\Controllers\Api\V1\CommentController::class, 'destroy']);
    });

    // Public comment routes
    Route::get('/posts/{postId}/comments', [App\Http\Controllers\Api\V1\CommentController::class, 'index']);
    Route::post('/comments', [App\Http\Controllers\Api\V1\CommentController::class, 'store']);
});


Route::get('/test-route', function () {
    return 'ok';
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');