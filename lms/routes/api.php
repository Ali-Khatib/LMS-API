<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;  



Route::get('/health', [HealthController::class,'index']);


Route::apiResource('/courses', CourseController::class);
Route::apiResource('lessons', LessonController::class);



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

