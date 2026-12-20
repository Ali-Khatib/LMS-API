# Day 6 – Authentication with Laravel Sanctum

## Implementation

- Installed and configured Laravel Sanctum.
- Created the personal_access_tokens database table.
- Added the HasApiTokens trait to the User model.
- Created RegisterRequest and LoginRequest for input validation.
- Implemented registration and login in AuthController.
- Implemented password verification and token generation.
- Implemented the authenticated user endpoint.
- Implemented logout through token revocation.
- Protected course and lesson endpoints using authentication middleware.
- Tested authentication endpoints using Postman.

## Concepts Covered

- Authentication versus authorization.
- Token-based authentication.
- Password hashing and verification.
- Laravel Sanctum.
- Bearer tokens.
- Authentication middleware.
- Token generation and revocation.
- Protected and public API routes.

## API Endpoints

- POST /api/register
- POST /api/login
- GET /api/user
- POST /api/logout

## HTTP Status Codes

- 200 OK
- 201 Created
- 401 Unauthorized
- 422 Unprocessable Content

## Commands

- composer require laravel/sanctum
- php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
- php artisan migrate
- php artisan make:controller AuthController
- php artisan make:request RegisterRequest
- php artisan make:request LoginRequest