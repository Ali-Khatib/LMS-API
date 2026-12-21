<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\LessonCompletionController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ProgressController;
use App\Http\Middleware\EnsureUserIsLearner;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', EnsureUserIsLearner::class])->group(function () {

    Route::post('/courses/{id}/enroll', [EnrollmentController::class, 'enroll']);

    Route::post('/lessons/{id}/complete', [LessonCompletionController::class, 'complete']);

    Route::get('/courses/{id}/progress', [ProgressController::class, 'show']);

    Route::get('/my-courses', [EnrollmentController::class, 'myCourses']);

});

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('courses', CourseController::class);

    Route::apiResource('lessons', LessonController::class);

    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/courses/{id}/lessons', [CourseController::class, 'lessons']);

});
