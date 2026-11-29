<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\FavoriteController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/books/{book}/favorite', [FavoriteController::class, 'store']);
    Route::delete('/books/{book}/favorite', [FavoriteController::class, 'destroy']);
    Route::apiResource('books', BookController::class);
});
