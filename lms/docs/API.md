# LMS API Documentation

## Overview

A RESTful Learning Management System API built with Laravel,
SQLite, Eloquent ORM and Laravel Sanctum.

## Base URL

```text
http://127.0.0.1:8000/api
```

## Request Headers

```text
Accept: application/json
Content-Type: application/json
Authorization: Bearer <token>
```

The Authorization header is required for protected endpoints.

Unauthenticated requests to protected endpoints return 401 Unauthorized.

## User Roles

### Trainer

- Create courses.
- Update and delete owned courses.
- Create, update and delete lessons within owned courses.
- Browse courses and lessons.

### Learner

- Browse courses and lessons.
- Enroll in courses.
- Retrieve enrolled courses.
- Complete lessons in enrolled courses.
- Retrieve course progress.

## Health Check

### GET /health

Verifies that the API is running.

Authentication: Not required.
Success status: 200 OK.

## Authentication

### POST /register

Registers a new user as a trainer or learner.

Authentication: Not required.

Request body:

```json
{
    "name": "Test Trainer",
    "email": "trainer@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "trainer"
}
```

The role field is optional and accepts trainer or learner.

If no role is provided, the user is registered as a learner.

Success status: 201 Created.
Validation failure: 422 Unprocessable Entity.

Returns user information and an authentication token.

### POST /login

Authenticates an existing user.

Authentication: Not required.

Request body:

```json
{
    "email": "learner@example.com",
    "password": "password123"
}
```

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

```text
GET /courses?search=Python&trainer_id=1&page=1
```

Each page contains up to 15 courses.

Course responses include trainer information when loaded.

Success status: 200 OK.

### GET /courses/{course}

Retrieves a specific course, including its trainer information
and associated lessons.

Success status: 200 OK.
Course not found: 404 Not Found.

### POST /courses

Creates a course.

Permission: Trainer only.

Request body:

```json
{
    "title": "Python Fundamentals",
    "description": "Introduction to Python programming."
}
```

The authenticated trainer is automatically assigned as the owner.

Success status: 201 Created.
Permission denied: 403 Forbidden.
Validation failure: 422 Unprocessable Entity.

### PUT or PATCH /courses/{course}

Updates an existing course.

Permission: Course owner only.

Example request body:

```json
{
    "title": "Advanced Python"
}
```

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

### GET /courses/{id}/lessons

Returns all lessons belonging to the specified course.

Authentication: Required.
Permission: Authenticated trainers and learners.

Returns an empty collection if the course has no lessons.

Success status: 200 OK.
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

```json
{
    "course_id": 1,
    "title": "Introduction to Variables",
    "content": "Variables store values."
}
```

Success status: 201 Created.
Permission denied: 403 Forbidden.
Validation failure: 422 Unprocessable Entity.

### PUT or PATCH /lessons/{lesson}

Updates an existing lesson.

Permission: Owner of the associated course.

Example request body:

```json
{
    "title": "Python Variables",
    "content": "Understanding Python variables."
}
```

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

New enrollment: 201 Created.
Existing enrollment: 200 OK.
Permission denied: 403 Forbidden.
Course not found: 404 Not Found.

### GET /my-courses

Returns all courses in which the authenticated learner is enrolled,
including trainer information.

Authentication: Required.
Permission: Learner only.

Returns an empty collection if the learner has no enrollments.

Success status: 200 OK.
Permission denied: 403 Forbidden.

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

```json
{
    "course_id": 1,
    "total_lessons": 4,
    "completed_lessons": 2,
    "progress": 50
}
```

Progress is calculated as:

```text
(completed lessons / total lessons) * 100
```

Courses containing no lessons return zero progress.

Success status: 200 OK.
Permission denied: 403 Forbidden.
Course not found: 404 Not Found.

## Authentication and Authorization

Laravel Sanctum provides token-based authentication.

CoursePolicy and LessonPolicy enforce resource permissions
and ownership restrictions.

The EnsureUserIsLearner middleware restricts the following
endpoints to authenticated learners:

- POST /courses/{id}/enroll
- GET /my-courses
- POST /lessons/{id}/complete
- GET /courses/{id}/progress

Unauthenticated users receive 401 Unauthorized.

Authenticated users without the required permissions
receive 403 Forbidden.

## Background Processing

New course enrollments dispatch an EnrollmentConfirmationJob.

The job is stored in the database queue and executed by
a Laravel queue worker.

Start the queue worker:

```bash
php artisan queue:work
```

The confirmation email includes the learner's name and course title.

Duplicate enrollment requests do not dispatch additional
confirmation jobs.

When the mail driver is configured as log, emails are written to:

```text
storage/logs/laravel.log
```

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

Coverage includes:

- Registration and authentication.
- Role-based authorization.
- Course and lesson ownership.
- Course and lesson CRUD operations.
- Missing resource handling.
- Course-specific lesson retrieval.
- Enrollment and duplicate enrollment prevention.
- Enrolled course retrieval.
- Lesson completion.
- Progress tracking.
- Pagination and filtering.
- Queue dispatching and email generation.
- Database seeding.

Run all tests from the lms directory:

```bash
php vendor/bin/pest
```

## Code Quality

Laravel Pint is used to maintain consistent PHP code formatting.

Format the codebase:

```bash
php vendor/bin/pint
```

Check formatting without modifying files:

```bash
php vendor/bin/pint --test
```

## Local Development

See the [project README](../../README.md) for complete
installation and environment configuration instructions.

From the lms directory, install dependencies:

```bash
composer install
```

Configure the environment file and generate the application key:

```bash
php artisan key:generate
```

For a newly configured database, run migrations and seed
sample learning data:

```bash
php artisan migrate --seed
```

The database seeder generates trainers, learners, courses,
lessons, enrollments and lesson completion records.

Start the API server:

```bash
php artisan serve
```

Start the queue worker in a separate terminal:

```bash
php artisan queue:work
```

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