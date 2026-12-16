# Day 8 - Enrollment, Progress Tracking and Database Optimization

## Implementation

- Implemented course enrollment for learners.
- Created the lesson_completions pivot table.
- Implemented lesson completion relationships.
- Restricted lesson completion to enrolled learners.
- Implemented dynamic course progress calculation.
- Added eager loading for course trainers.
- Implemented pagination for courses and lessons.
- Added course searching and filtering through query parameters.
- Tested API functionality using Postman.

## Concepts Covered

- Business logic.
- Many-to-many relationships.
- Pivot tables and composite unique constraints.
- Idempotency.
- Eager loading and lazy loading.
- N+1 query problem.
- Pagination.
- Query Builder.
- Searching and filtering.
- Conditional database queries.

## New API Endpoints

- POST /api/courses/{id}/enroll
- POST /api/lessons/{id}/complete
- GET /api/courses/{id}/progress

## Query Parameters

- GET /api/courses?page=2
- GET /api/courses?search=Python
- GET /api/courses?trainer_id=3
- GET /api/courses?search=Python&trainer_id=3&page=1

## Commands

- php artisan make:controller EnrollmentController
- php artisan make:migration create_lesson_completions_table
- php artisan make:controller LessonCompletionController
- php artisan make:controller ProgressController
- php artisan migrate