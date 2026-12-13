# Day 4 – REST APIs and CRUD Operations

## Implementation

- Implemented CourseController with five CRUD methods.
- Registered REST-style API routes.
- Implemented course creation, retrieval, updating and deletion.
- Used Eloquent methods to interact with the database.
- Used Postman to test HTTP requests.
- Implemented appropriate HTTP response status codes.

## Concepts Covered

- REST API architecture.
- CRUD operations.
- HTTP methods: GET, POST, PUT, PATCH and DELETE.
- HTTP request headers and body.
- Dynamic route parameters.
- Laravel Request class.
- Eloquent methods: all(), findOrFail(), create(), update() and delete().
- JSON responses and HTTP status codes.

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/courses | Retrieve all courses |
| GET | /api/courses/{id} | Retrieve a specific course |
| POST | /api/courses | Create a course |
| PUT | /api/courses/{id} | Update course attributes |
| PATCH | /api/courses/{id} | Partially update a course |
| DELETE | /api/courses/{id} | Delete a course |

## HTTP Status Codes

- 200 OK
- 201 Created
- 204 No Content
- 404 Not Found
- 500 Internal Server Error

## Commands

- php artisan make:controller CourseController --api
- php artisan route:list --path=api
- php artisan serve