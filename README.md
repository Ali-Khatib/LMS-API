# LMS API

A RESTful Learning Management System API built with Laravel. Trainers can create and manage courses and lessons, while learners can enroll in courses, complete lessons and track their learning progress.

## Technologies

- PHP and Laravel
- SQLite and Eloquent ORM
- Laravel Sanctum
- Laravel Queues and Mail
- Pest
- Laravel Pint

## Features

- User registration, login, logout and token-based authentication.
- Trainer and learner roles with role-based middleware.
- Course and lesson CRUD operations.
- Resource ownership authorization using policies.
- Request validation and structured JSON responses.
- Course enrollment and enrolled course retrieval.
- Lesson completion and progress tracking.
- Course search, filtering and pagination.
- Asynchronous enrollment confirmation emails.
- Automated feature and regression tests.

## Installation

Clone the repository and navigate to the Laravel application:

```bash
git clone https://github.com/Ali-Khatib/LMS-API.git
cd LMS-API/lms
```

Install dependencies:

```bash
composer install
```

Create the environment file using PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

## Database Setup

Configure the following values in `.env`:

```env
DB_CONNECTION=sqlite
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

Create the SQLite database if it does not already exist:

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
```

Run migrations and seed a new database:

```bash
php artisan migrate --seed
```

The database seeder generates trainers, learners, courses, lessons, enrollments and lesson completions for development and demonstration purposes.

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

API base URL:

http://127.0.0.1:8000/api

Start the queue worker in a separate terminal:

```bash
php artisan queue:work
```

Enrollment confirmation emails are written to `storage/logs/laravel.log` when using the log mail driver.

## User Roles

### Trainer

- Create courses and lessons.
- Update and delete owned courses and lessons.
- Browse available courses.

### Learner

- Browse and search courses.
- Enroll in courses.
- Retrieve enrolled courses.
- Complete lessons.
- Track course progress.

Users can register as either a trainer or a learner. The default registration role is learner.

## Testing

Run the complete automated test suite:

```bash
php vendor/bin/pest
```

The tests cover authentication, authorization, validation, course and lesson operations, enrollments, progress tracking, queued emails and database seeding.

## Code Quality

Format the PHP source code:

```bash
php vendor/bin/pint
```

Verify formatting without modifying files:

```bash
php vendor/bin/pint --test
```

## API Documentation

- [API Reference](lms/docs/API.md)
- Postman collections are available in `lms/docs/`.

Protected endpoints require a valid Sanctum Bearer token.

## Frontend

The React and TypeScript frontend is maintained in a separate repository:

[LMS Interface](https://github.com/Ali-Khatib/LMS-Interface)