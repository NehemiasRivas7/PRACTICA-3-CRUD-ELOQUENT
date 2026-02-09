<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function () {
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show'])->missing(fn () => response()->json(['message' => 'No se encontró un usuario con ese id.'], 404));
    Route::put('/users/{user}', [UserController::class, 'update'])->missing(fn () => response()->json(['message' => 'No se encontró un usuario con ese id.'], 404));
    Route::patch('/users/{user}', [UserController::class, 'update'])->missing(fn () => response()->json(['message' => 'No se encontró un usuario con ese id.'], 404));
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->missing(fn () => response()->json(['message' => 'No se encontró un usuario con ese id.'], 404));
    Route::post('/users/{id}/restore', [UserController::class, 'restore']);
    });
