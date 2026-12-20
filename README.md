# Day 1 – Laravel Fundamentals

## Implementation

- Installed and configured Laravel 13 with SQLite.
- Configured environment variables and ran initial database migrations.
- Created a Hello World route that returns a JSON response.
- Implemented HealthController with an index() method.
- Registered API routes in bootstrap/app.php.

## API Endpoints

- `GET /hello` – Returns a Hello World JSON response.
- `GET /api/health` – Returns a successful health-check response with HTTP status 200.

## Concepts Covered

- Laravel project structure and request lifecycle.
- Routing and controllers.
- Response factory and JSON responses.
- SQLite configuration and database migrations.

## Running the Application

Run the following command from the `lms` directory:

`php artisan serve`

Application URL: http://127.0.0.1:8000
