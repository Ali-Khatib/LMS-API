# Learning Management System API

A RESTful Learning Management System backend built with Laravel. The API supports course and lesson management, authentication, role-based authorization, enrollment, learning progress and asynchronous email notifications.

## Technology Stack

- PHP 8.5
- Laravel
- PostgreSQL 17
- Eloquent ORM
- Laravel Sanctum
- Docker and Docker Compose
- Mailpit
- Swagger / OpenAPI
- Pest
- Laravel Pint
- GitHub Actions

## Features

### Authentication and Security

- User registration and authentication
- Trainer and learner roles
- Sanctum access tokens with a 60-minute expiration
- Refresh token rotation with a seven-day expiration deadline
- Token revocation upon logout
- Role-based middleware and authorization policies
- API rate limiting

### Learning Management

- Course and lesson CRUD operations
- Course ownership authorization
- Search, filtering and pagination
- Course enrollment and lesson completion
- Learning progress tracking
- Asynchronous enrollment confirmation emails

## Local Development Setup

### Prerequisites

- Git
- Docker Desktop or Docker Engine with Docker Compose

PHP, Composer, PostgreSQL and Mailpit do not need to be installed separately for Docker-based development.

### Installation

Clone the repository:

```bash
git clone https://github.com/Ali-Khatib/LMS-API.git
cd LMS-API/lms
```

Create the environment file:

```powershell
Copy-Item .env.example .env
```

For Linux or macOS:

```bash
cp .env.example .env
```

Build the application image:

```bash
docker compose build app
```

Generate an application key:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

Copy the generated key into the `APP_KEY` variable in `.env`.

Start the database and email services:

```bash
docker compose up -d postgres mailpit
```

Run database migrations:

```bash
docker compose run --rm app php artisan migrate
```

Optionally populate a new development database with sample data:

```bash
docker compose run --rm app php artisan db:seed
```

Start all services:

```bash
docker compose up -d
```

## Docker Services

| Service | Responsibility | Address |
|---|---|---|
| App | Laravel REST API | localhost:8000 |
| PostgreSQL | Application database | localhost:5432 |
| Worker | Background queue processing | Internal |
| Mailpit | Development email testing | localhost:8025 |

PostgreSQL data is persisted using a Docker named volume.

## API Documentation

Interactive Swagger documentation:

http://localhost:8000/api/documentation

Additional API documentation and Postman collections are available in `lms/docs/`.

## Rate Limiting

- Login: 5 requests per minute per IP address.
- Registration: 5 requests per minute per IP address.
- Refresh: 10 requests per minute per IP address.
- Protected endpoints: 60 requests per minute per authenticated user, shared across protected routes.

Exceeding a limit returns HTTP 429 Too Many Requests.

## Background Jobs

Successful new enrollments dispatch an email confirmation job.

The Docker worker processes jobs asynchronously. Failed jobs can be attempted up to three times, with a 10-second backoff between attempts.

Development emails are captured by Mailpit.

Inspect failed jobs:

```bash
docker compose exec app php artisan queue:failed
```

## Automated Testing

Run the Pest test suite inside Docker:

```bash
docker compose exec app php vendor/bin/pest
```

Tests use an isolated in-memory SQLite database rather than the PostgreSQL development database.

Check code formatting:

```bash
docker compose exec app php vendor/bin/pint --test
```

GitHub Actions automatically runs Pest tests on pull requests targeting main and pushes to main.

## Useful Commands

Check running containers:

```bash
docker compose ps
```

View application logs:

```bash
docker compose logs -f app
```

View worker logs:

```bash
docker compose logs -f worker
```

Rebuild after changing application code or dependencies:

```bash
docker compose up -d --build
```

Stop containers while preserving database data:

```bash
docker compose down
```

## Development Configuration

The provided Docker configuration is intended for local development. Production deployments require appropriate server infrastructure, HTTPS, secure credentials and disabled application debug mode.

Never commit the actual `.env` file.