# Day 4 – REST APIs and CRUD Operations

## Implementation

- Implemented full CRUD operations for courses and lessons.
- Created CourseController and LessonController.
- Implemented automatic resource routing using Route::apiResource().
- Created CourseResource and LessonResource to control JSON responses.
- Implemented resource collections for multiple records.
- Used appropriate HTTP status codes.
- Used Postman for API testing.

## Concepts Covered

- REST API architecture.
- CRUD operations.
- HTTP methods: GET, POST, PUT, PATCH and DELETE.
- HTTP request headers and body.
- Dynamic route parameters.
- Laravel Request class.
- Eloquent database operations.
- Resource routing.
- API Resources and resource collections.
- JSON response transformation.
- HTTP status codes.

## API Endpoints

### Courses

- GET /api/courses
- GET /api/courses/{id}
- POST /api/courses
- PUT /api/courses/{id}
- PATCH /api/courses/{id}
- DELETE /api/courses/{id}

### Lessons

- GET /api/lessons
- GET /api/lessons/{id}
- POST /api/lessons
- PUT /api/lessons/{id}
- PATCH /api/lessons/{id}
- DELETE /api/lessons/{id}

## HTTP Status Codes

- 200 OK
- 201 Created
- 204 No Content
- 404 Not Found

## Commands

- php artisan make:controller CourseController --api
- php artisan make:controller LessonController --api
- php artisan make:resource CourseResource
- php artisan make:resource LessonResource
- php artisan route:list --path=api
- php artisan serve