# LMS API Documentation

## Overview

A RESTful Learning Management System API built with Laravel,
SQLite, Eloquent ORM and Laravel Sanctum.

## Base URL

http://127.0.0.1:8000/api

## Request Headers

Accept: application/json
Content-Type: application/json
Authorization: Bearer <token>

The Authorization header is required for protected endpoints.

## User Roles

### Trainer

- Create courses.
- Update and delete owned courses.
- Create, update and delete lessons within owned courses.
- Browse courses and lessons.

### Learner

- Browse courses and lessons.
- Enroll in courses.
- Complete lessons in enrolled courses.
- Retrieve course progress.

## Health Check

### GET /health

Verifies that the API is running.

Authentication: Not required.
Success status: 200 OK.

## Authentication

### POST /register

Registers a new learner.

Authentication: Not required.

Request body:
{
    "name": "Test Learner",
    "email": "learner@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}

Success status: 201 Created.
Validation failure: 422 Unprocessable Entity.

Returns user information and an authentication token.

### POST /login

Authenticates an existing user.

Request body:
{
    "email": "learner@example.com",
    "password": "password123"
}

Success status: 200 OK.
Invalid credentials: 401 Unauthorized.
Validation failure: 422 Unprocessable Entity.

Returns user information and an authentication token.

### GET /user

Returns the currently authenticated user.

Authentication: Required.
Success status: 200 OK.

### POST /logout

Revokes the current authentication token.

Authentication: Required.
Success status: 200 OK.

## Courses

All course endpoints require authentication.

### GET /courses

Returns a paginated collection of courses.

Optional query parameters:

- search: Filter courses by title.
- trainer_id: Filter courses by trainer.
- page: Select the results page.

Example:

GET /courses?search=Python&trainer_id=1&page=1

Each page contains up to 15 courses.

Course responses include trainer information when loaded.

Success status: 200 OK.

### GET /courses/{course}

Retrieves a specific course.

Success status: 200 OK.
Course not found: 404 Not Found.

### POST /courses

Creates a course.

Permission: Trainer only.

Request body:
{
    "title": "Python Fundamentals",
    "description": "Introduction to Python programming."
}

The authenticated trainer is automatically assigned as the owner.

Success status: 201 Created.
Permission denied: 403 Forbidden.
Validation failure: 422 Unprocessable Entity.

### PUT or PATCH /courses/{course}

Updates an existing course.

Permission: Course owner only.

Example request body:
{
    "title": "Advanced Python"
}

Course ownership cannot be reassigned through this endpoint.

Success status: 200 OK.
Permission denied: 403 Forbidden.
Course not found: 404 Not Found.
Validation failure: 422 Unprocessable Entity.

### DELETE /courses/{course}

Deletes an existing course.

Permission: Course owner only.

Success status: 204 No Content.
Permission denied: 403 Forbidden.
Course not found: 404 Not Found.

## Lessons

All lesson endpoints require authentication.

### GET /lessons

Returns a paginated collection of lessons.

Each page contains up to 15 lessons.

Success status: 200 OK.

### GET /lessons/{lesson}

Retrieves a specific lesson.

Success status: 200 OK.
Lesson not found: 404 Not Found.

### POST /lessons

Creates a lesson within a course.

Permission: Owner of the associated course.

Request body:
{
    "course_id": 1,
    "title": "Introduction to Variables",
    "content": "Variables store values."
}

Success status: 201 Created.
Permission denied: 403 Forbidden.
Validation failure: 422 Unprocessable Entity.

### PUT or PATCH /lessons/{lesson}

Updates an existing lesson.

Permission: Owner of the associated course.

Example request body:
{
    "title": "Python Variables",
    "content": "Understanding Python variables."
}

Lessons cannot be reassigned to another course through this endpoint.

Success status: 200 OK.
Permission denied: 403 Forbidden.
Lesson not found: 404 Not Found.
Validation failure: 422 Unprocessable Entity.

### DELETE /lessons/{lesson}

Deletes an existing lesson.

Permission: Owner of the associated course.

Success status: 204 No Content.
Permission denied: 403 Forbidden.
Lesson not found: 404 Not Found.

## Enrollment

### POST /courses/{id}/enroll

Enrolls the authenticated learner in a course.

Authentication: Required.
Permission: Learner only.
Request body: Not required.

Repeated enrollment requests do not create duplicate records.

A successful new enrollment dispatches an asynchronous
confirmation email job.

Success status: 200 OK.
Permission denied: 403 Forbidden.
Course not found: 404 Not Found.

## Lesson Completion

### POST /lessons/{id}/complete

Marks a lesson as completed by the authenticated learner.

Authentication: Required.
Permission: Learner enrolled in the associated course.
Request body: Not required.

Repeated requests do not create duplicate completion records.

Success status: 200 OK.
Permission denied: 403 Forbidden.
Lesson not found: 404 Not Found.

## Progress Tracking

### GET /courses/{id}/progress

Retrieves the authenticated learner's progress in a course.

Authentication: Required.
Permission: Learner enrolled in the course.

Example response:
{
    "course_id": 1,
    "total_lessons": 4,
    "completed_lessons": 2,
    "progress": 50
}

Progress is calculated as:

(completed lessons / total lessons) * 100

Courses containing no lessons return zero progress.

Success status: 200 OK.
Permission denied: 403 Forbidden.
Course not found: 404 Not Found.

## Background Processing

New course enrollments dispatch an EnrollmentConfirmationJob.

The job is stored in the database queue and executed by
a Laravel queue worker.

Start the queue worker:

php artisan queue:work

The confirmation email includes the learner's name and course title.

Duplicate enrollment requests do not dispatch additional
confirmation jobs.

During local development, emails are written to:

storage/logs/laravel.log

## HTTP Status Codes

- 200 OK: Successful request.
- 201 Created: Resource successfully created.
- 204 No Content: Resource successfully deleted.
- 401 Unauthorized: Authentication required or invalid credentials.
- 403 Forbidden: Insufficient permissions.
- 404 Not Found: Requested resource does not exist.
- 422 Unprocessable Entity: Request validation failed.
- 500 Internal Server Error: Unexpected server error.

## Automated Testing

The API uses Pest for automated feature testing.

Coverage includes authentication, authorization, course and lesson
operations, enrollment, lesson completion, progress tracking,
pagination, filtering, queue dispatching and email generation.

Run all tests:

php vendor/bin/pest

## Local Development

Install dependencies:

composer install

Configure the environment file and generate the application key.

php artisan key:generate

Run database migrations:

php artisan migrate

Start the API server:

php artisan serve

Start the queue worker in a separate terminal:

php artisan queue:work

## Technology Stack

- PHP
- Laravel
- SQLite
- Eloquent ORM
- Laravel Sanctum
- Laravel Queues
- Laravel Mail
- Blade
- Pest
- Laravel Pint