# LMS API Documentation

## 1. Overview

A RESTful Learning Management System API built with Laravel,
PostgreSQL, Eloquent ORM and Laravel Sanctum.

The application is containerized using Docker Compose, with
separate services for the Laravel application, PostgreSQL,
queue worker and Mailpit.

## 2. Base URL

```text
http://localhost:8000/api
```

## 3. Interactive API Documentation

Swagger UI provides interactive OpenAPI documentation:

```text
http://localhost:8000/api/documentation
```

Developers can inspect endpoints, request fields, response
structures and authentication requirements, and execute API
requests directly through Swagger.

## 4. Request Headers

```http
Accept: application/json
Content-Type: application/json
Authorization: Bearer YOUR_ACCESS_TOKEN
```

The Authorization header is required for protected endpoints.

Public authentication endpoints do not require an access token.

## 5. User Roles

### Trainer

- Create courses.
- Update and delete owned courses.
- Create, update and delete lessons within owned courses.
- Browse courses and lessons.

### Learner

- Browse courses and lessons.
- Enroll in courses.
- Retrieve enrolled courses.
- Complete lessons within enrolled courses.
- Retrieve course progress.

Authorization is enforced through Laravel policies and middleware.

## 6. Authentication and Token Management

The API uses Laravel Sanctum for access token authentication.

### Access Tokens

- Expire after 60 minutes.
- Authenticate requests to protected endpoints.
- Are sent through the Authorization Bearer header.

### Refresh Tokens

- Have an expiration deadline of seven days from initial authentication.
- Are used to obtain new access and refresh tokens.
- Are stored as SHA-256 hashes in the database.
- Are invalidated after successful use.
- Preserve their original expiration deadline during rotation.

Access and refresh tokens must be treated as sensitive credentials.

### Token Rotation

When a valid refresh token is submitted:

1. The backend verifies the token and its expiration.
2. The previous refresh token is revoked.
3. The associated access token is revoked.
4. New access and refresh tokens are generated.
5. The original refresh token expiration deadline is preserved.

Once the refresh token expires, the user must authenticate again
to obtain additional access tokens.

Logging out revokes both tokens associated with the current
authenticated session.

## 7. Health Check

### GET /health

Verifies that the application API is running.

Authentication: Not required.

Responses:

- 200 OK: API is running successfully.

## 8. Authentication Endpoints

### POST /register

Registers a new user and generates authentication tokens.

Authentication: Not required.

Request body:

```json
{
    "name": "Test Learner",
    "email": "learner@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "learner"
}
```

Supported roles:

- learner
- trainer

The default role is learner.

Example response:

```json
{
    "user": {
        "id": 1,
        "name": "Test Learner",
        "email": "learner@example.com",
        "role": "learner"
    },
    "token": "access_token_here",
    "refresh_token": "refresh_token_here"
}
```

Responses:

- 201 Created: Registration successful.
- 422 Unprocessable Entity: Validation failed.
- 429 Too Many Requests: Rate limit exceeded.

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

Returns user information, an access token and a refresh token.

Responses:

- 200 OK: Login successful.
- 401 Unauthorized: Invalid credentials.
- 422 Unprocessable Entity: Validation failed.
- 429 Too Many Requests: Rate limit exceeded.

### POST /refresh

Generates new access and refresh tokens.

Authentication: Access token not required.

Request body:

```json
{
    "refresh_token": "YOUR_REFRESH_TOKEN"
}
```

The refresh token must contain exactly 64 characters.

Returns user information and newly generated tokens.

The previous tokens are invalidated after successful rotation.

Responses:

- 200 OK: Tokens successfully rotated.
- 401 Unauthorized: Invalid or expired refresh token.
- 422 Unprocessable Entity: Validation failed.
- 429 Too Many Requests: Rate limit exceeded.

### GET /user

Returns information about the currently authenticated user.

Authentication: Required.

Responses:

- 200 OK: User information retrieved.
- 401 Unauthorized: Unauthenticated.
- 429 Too Many Requests: Rate limit exceeded.

### POST /logout

Revokes the current access token and its associated refresh token.

Authentication: Required.

Request body: Not required.

Example response:

```json
{
    "message": "Logged out successfully"
}
```

Responses:

- 200 OK: Logout successful.
- 401 Unauthorized: Unauthenticated.
- 429 Too Many Requests: Rate limit exceeded.

## 9. Courses

All course endpoints require authentication.

### GET /courses

Returns a paginated collection of courses.

Optional query parameters:

| Parameter | Type | Description |
|---|---|---|
| search | string | Filter courses by title |
| trainer_id | integer | Filter courses by trainer |
| page | integer | Select the results page |

Example:

```text
GET /courses?search=Python&trainer_id=1&page=1
```

Each page contains up to 15 courses.

Course responses include trainer and lesson information when
the corresponding relationships are loaded.

Example response structure:

```json
{
    "data": [
        {
            "id": 1,
            "trainer_id": 2,
            "title": "Python Fundamentals",
            "description": "Introduction to Python",
            "trainer": {
                "id": 2,
                "name": "Test Trainer"
            }
        }
    ],
    "links": {},
    "meta": {}
}
```

Responses:

- 200 OK: Courses retrieved.
- 401 Unauthorized: Unauthenticated.
- 429 Too Many Requests: Rate limit exceeded.

### GET /courses/{course}

Retrieves a specific course and its available related information.

Example:

```text
GET /courses/1
```

Responses:

- 200 OK: Course retrieved.
- 401 Unauthorized: Unauthenticated.
- 404 Not Found: Course does not exist.
- 429 Too Many Requests: Rate limit exceeded.

### POST /courses

Creates a new course.

Permission: Trainer only.

Request body:

```json
{
    "title": "Python Fundamentals",
    "description": "Introduction to Python programming."
}
```

The authenticated trainer is automatically assigned as the
course owner.

Responses:

- 201 Created: Course created successfully.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Insufficient permissions.
- 422 Unprocessable Entity: Validation failed.
- 429 Too Many Requests: Rate limit exceeded.

### PUT or PATCH /courses/{course}

Updates an existing course.

Permission: Course owner only.

Example request body:

```json
{
    "title": "Advanced Python",
    "description": "Advanced Python programming concepts."
}
```

Course ownership cannot be reassigned through this endpoint.

Responses:

- 200 OK: Course updated.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Insufficient permissions.
- 404 Not Found: Course does not exist.
- 422 Unprocessable Entity: Validation failed.
- 429 Too Many Requests: Rate limit exceeded.

### DELETE /courses/{course}

Deletes an existing course.

Permission: Course owner only.

Responses:

- 204 No Content: Course deleted.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Insufficient permissions.
- 404 Not Found: Course does not exist.
- 429 Too Many Requests: Rate limit exceeded.

### GET /courses/{id}/lessons

Returns lessons belonging exclusively to the specified course.

Example:

```text
GET /courses/1/lessons
```

Responses:

- 200 OK: Lessons retrieved.
- 401 Unauthorized: Unauthenticated.
- 404 Not Found: Course does not exist.
- 429 Too Many Requests: Rate limit exceeded.

## 10. Lessons

All lesson endpoints require authentication.

### GET /lessons

Returns a paginated collection of lessons.

Each page contains up to 15 lessons.

Optional query parameter:

- page: Select the results page.

Example lesson resource:

```json
{
    "id": 1,
    "course_id": 2,
    "title": "Introduction to Variables",
    "content": "Variables store values."
}
```

Responses:

- 200 OK: Lessons retrieved.
- 401 Unauthorized: Unauthenticated.
- 429 Too Many Requests: Rate limit exceeded.

### GET /lessons/{lesson}

Retrieves a specific lesson.

Responses:

- 200 OK: Lesson retrieved.
- 401 Unauthorized: Unauthenticated.
- 404 Not Found: Lesson does not exist.
- 429 Too Many Requests: Rate limit exceeded.

### POST /lessons

Creates a lesson within an existing course.

Permission: Owner of the associated course.

Request body:

```json
{
    "course_id": 1,
    "title": "Introduction to Variables",
    "content": "Variables store values."
}
```

Responses:

- 201 Created: Lesson created.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Insufficient permissions.
- 422 Unprocessable Entity: Validation failed.
- 429 Too Many Requests: Rate limit exceeded.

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

Lessons cannot be reassigned to another course through
this endpoint.

Responses:

- 200 OK: Lesson updated.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Insufficient permissions.
- 404 Not Found: Lesson does not exist.
- 422 Unprocessable Entity: Validation failed.
- 429 Too Many Requests: Rate limit exceeded.

### DELETE /lessons/{lesson}

Deletes an existing lesson.

Permission: Owner of the associated course.

Responses:

- 204 No Content: Lesson deleted.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Insufficient permissions.
- 404 Not Found: Lesson does not exist.
- 429 Too Many Requests: Rate limit exceeded.

## 11. Enrollment

### POST /courses/{id}/enroll

Enrolls the authenticated learner in a course.

Authentication: Required.

Permission: Learner only.

Request body: Not required.

New enrollments dispatch an asynchronous confirmation email job.

Repeated enrollment requests do not create duplicate enrollment
records or dispatch additional confirmation jobs.

Example response:

```json
{
    "message": "Enrollment successful"
}
```

Responses:

- 201 Created: New enrollment.
- 200 OK: Learner already enrolled.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Learner access required.
- 404 Not Found: Course does not exist.
- 429 Too Many Requests: Rate limit exceeded.

### GET /my-courses

Returns courses in which the authenticated learner is enrolled.

Authentication: Required.

Permission: Learner only.

Responses:

- 200 OK: Enrolled courses retrieved.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Learner access required.
- 429 Too Many Requests: Rate limit exceeded.

## 12. Lesson Completion

### POST /lessons/{id}/complete

Marks a lesson as completed by the authenticated learner.

Authentication: Required.

Permission: Learner enrolled in the associated course.

Request body: Not required.

Repeated requests do not create duplicate lesson completion
records.

Responses:

- 200 OK: Lesson marked as completed.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Enrollment or learner access required.
- 404 Not Found: Lesson does not exist.
- 429 Too Many Requests: Rate limit exceeded.

## 13. Progress Tracking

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

Progress is rounded to two decimal places.

Courses containing no lessons return zero progress.

Responses:

- 200 OK: Progress retrieved.
- 401 Unauthorized: Unauthenticated.
- 403 Forbidden: Enrollment or learner access required.
- 404 Not Found: Course does not exist.
- 429 Too Many Requests: Rate limit exceeded.

## 14. Rate Limiting

Laravel rate limiting middleware restricts excessive API requests.

Rate limit configuration is defined in AppServiceProvider.php
and applied to endpoints through routes/api.php.

| Endpoint | Limit | Identification |
|---|---|---|
| Login | 5 requests per minute | IP address |
| Register | 5 requests per minute | IP address |
| Refresh | 10 requests per minute | IP address |
| Protected endpoints | 60 requests per minute | User ID |

The protected endpoint allowance is shared across the protected
routes assigned to the lms-api rate limiter.

Requests exceeding the configured allowance receive:

```http
429 Too Many Requests
```

Requests are accepted again after the rate limit window expires.

## 15. Background Processing

New course enrollments dispatch an EnrollmentConfirmationJob.

The job is stored in the PostgreSQL-backed database queue and
processed asynchronously by a dedicated Docker worker container.

The confirmation email contains:

- Learner name.
- Course title.
- Enrollment confirmation message.

### Failed Jobs

Email jobs are configured for up to three attempts with a
10-second backoff between unsuccessful attempts.

Jobs that exhaust their attempts are recorded in the
failed_jobs database table.

Inspect failed jobs:

```bash
docker compose exec app php artisan queue:failed
```

Retry a specific failed job:

```bash
docker compose exec app php artisan queue:retry JOB_UUID
```

These commands should be executed from the lms directory.

### Mailpit

Development emails are captured by Mailpit instead of being
delivered to real email addresses.

Mailpit interface:

```text
http://localhost:8025
```

The Laravel application communicates with Mailpit using SMTP
through the Docker network.

## 16. Docker Environment

The development environment consists of four services.

| Service | Responsibility |
|---|---|
| app | Laravel API server |
| postgres | PostgreSQL database |
| worker | Asynchronous queue processing |
| mailpit | Development SMTP and email interface |

The PostgreSQL database uses a named Docker volume to preserve
data when containers are restarted or removed.

The application and worker use the same Laravel application image.

Refer to the root README for complete installation and startup
instructions.

## 17. HTTP Status Codes

| Status | Meaning |
|---|---|
| 200 OK | Successful request |
| 201 Created | Resource successfully created |
| 204 No Content | Resource successfully deleted |
| 401 Unauthorized | Authentication required or invalid credentials |
| 403 Forbidden | Insufficient permissions |
| 404 Not Found | Requested resource does not exist |
| 422 Unprocessable Entity | Request validation failed |
| 429 Too Many Requests | Rate limit exceeded |
| 500 Internal Server Error | Unexpected server error |

## 18. Automated Testing

The API uses Pest for automated feature testing.

Test coverage includes:

- Registration and login.
- Authentication and authorization.
- Course and lesson operations.
- Search, filtering and pagination.
- Course enrollment.
- Lesson completion.
- Progress tracking.
- Database seeding.
- Queue dispatching and email generation.
- Access token expiration.
- Refresh token expiration and rotation.
- Token revocation.
- API rate limiting.

Run the test suite locally from the lms directory:

```bash
php vendor/bin/pest
```

Run tests inside Docker:

```bash
docker compose exec app php vendor/bin/pest
```

Tests use an isolated in-memory SQLite database and do not
modify the PostgreSQL development database.

## 19. Continuous Integration

GitHub Actions automatically executes the Pest test suite when:

- A pull request targeting main is opened or updated.
- Changes are pushed to main.
- The workflow is manually triggered.

The workflow installs PHP and Composer dependencies, prepares
the testing environment and executes the automated tests.

## 20. Code Quality

Laravel Pint is used to enforce consistent PHP code formatting.

Format the code:

```bash
php vendor/bin/pint
```

Verify formatting:

```bash
php vendor/bin/pint --test
```

Check dependencies for known security advisories:

```bash
composer audit
```

## 21. Technology Stack

- PHP 8.5
- Laravel
- PostgreSQL 17
- Eloquent ORM
- Laravel Sanctum
- Laravel Queues
- Laravel Mail
- Blade
- Docker
- Docker Compose
- Mailpit
- Swagger
- OpenAPI
- Pest
- Laravel Pint
- GitHub Actions

## 22. Development Security

The Docker configuration is intended for local development.

Production deployment requires appropriate infrastructure,
HTTPS, secure credentials, disabled debug mode and suitable
security configuration.

The actual .env file must never be committed to version control.