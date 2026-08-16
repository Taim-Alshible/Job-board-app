<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobPostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/job-posts', [JobPostController::class, 'index'])->middleware('auth:sanctum');
Route::get('job-posts/{JobPost}', [JobPostController::class, 'show'])->middleware('auth:sanctum');
Route::post('/job-posts', [JobPostController::class, 'store'])->middleware('auth:sanctum');
