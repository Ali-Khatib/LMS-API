# Day 5 – Input Validation and Form Requests

## Implementation

- Created StoreCourseRequest and UpdateCourseRequest.
- Created StoreLessonRequest and UpdateLessonRequest.
- Implemented validation for course and lesson creation and updates.
- Implemented trainer role validation using Rule::exists().
- Replaced only() with validated() in both controllers.
- Tested valid and invalid requests using Postman.
- Implemented automatic HTTP 422 validation error responses.

## Concepts Covered

- Input validation.
- Form Requests.
- Validation versus authorization.
- Required and optional fields.
- String and array validation syntax.
- Database existence validation.
- Conditional validation using sometimes.
- Automatic exception handling.
- HTTP 422 Unprocessable Content.

## Commands

- php artisan make:request StoreCourseRequest
- php artisan make:request UpdateCourseRequest
- php artisan make:request StoreLessonRequest
- php artisan make:request UpdateLessonRequest