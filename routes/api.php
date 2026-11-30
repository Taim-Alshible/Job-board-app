<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobPostController;
use Illuminate\Http\Request;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/job-posts', [JobPostController::class, 'index'])->middleware('auth:sanctum');
Route::post('/job-posts', [JobPostController::class, 'store'])->middleware('auth:sanctum');
Route::patch('job-posts/{jobPost}', [JobPostController::class, 'update'])->middleware('auth:sanctum');
Route::get('job-posts/{jobPost}', [JobPostController::class, 'show'])->middleware('auth:sanctum');
Route::delete('job-posts/{jobPost}', [JobPostController::class, 'destroy'])->middleware('auth:sanctum');
