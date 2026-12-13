<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\CourseController;


Route::get('/health', [HealthController::class,'index']);

Route::get('/courses', [CourseController::class, 'index']);

Route::get('/courses/{id}', [CourseController::class,'show']);

Route::post('/courses', [CourseController::class,'store']);

Route::put('/courses/{id}', [CourseController::class, 'update']);

Route::patch('/courses/{id}', [CourseController::class, 'update']);

Route::delete('/courses/{id}', [CourseController::class, 'destroy']);