<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;  
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonCompletionController;
use App\Http\Controllers\ProgressController;


Route::get('/health', [HealthController::class,'index']);


Route::apiResource('courses', CourseController::class)
    ->middleware('auth:sanctum');

Route::apiResource('lessons', LessonController::class)
    ->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/user', [AuthController::class, 'user'])
    ->middleware('auth:sanctum');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
    
Route::post('/courses/{id}/enroll', [EnrollmentController::class, 'enroll'])
    ->middleware('auth:sanctum');

Route::post('/lessons/{id}/complete', [LessonCompletionController::class, 'complete'])
    ->middleware('auth:sanctum');

Route::get('/courses/{id}/progress', [ProgressController::class, 'show'])
    ->middleware('auth:sanctum');

    
/*
Route::get('/courses', [CourseController::class, 'index']);

Route::get('/courses/{id}', [CourseController::class,'show']);

Route::post('/courses', [CourseController::class,'store']);

Route::put('/courses/{id}', [CourseController::class, 'update']);

Route::patch('/courses/{id}', [CourseController::class, 'update']);

Route::delete('/courses/{id}', [CourseController::class, 'destroy']);

Route::get('/lessons', [LessonController::class, 'index']);

Route:: get('lessons/{id}', [LessonController::class,'show']);

Route:: post('/lessons', [LessonController::class,'store']);

Route::delete('/lessons/{id}', [LessonController::class,'destory']);

Route::put('/lessons/{id}', [LessonController::class,'update']);

Route::patch('/lessons/{id}', [LessonController::class,'update']);

Route::delete('/lessons/{id}', [LessonController::class,'destroy']);

*/

