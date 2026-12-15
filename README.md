# Day 7 - Authorization, Policies and Middleware

## Implementation

- Added isTrainer() and isLearner() methods to the User model.
- Implemented CoursePolicy and LessonPolicy.
- Integrated Gate authorization into CourseController and LessonController.
- Restricted course creation to trainers.
- Restricted course and lesson modifications to their owning trainers.
- Implemented automatic course ownership assignment.
- Prevented unauthorized ownership changes through Form Requests.
- Tested authorization using two trainer accounts and one learner account in Postman.

## Concepts Covered

- Authentication versus authorization.
- Role-based access control.
- Laravel Gates and Policies.
- Resource ownership.
- Automatic policy discovery.
- Eloquent relationship-based creation.
- Authorization exceptions.
- Protection against ownership manipulation.

## HTTP Status Codes

- 200 OK
- 201 Created
- 204 No Content
- 401 Unauthorized
- 403 Forbidden
- 404 Not Found
- 422 Unprocessable Content

## Commands

- php artisan make:policy CoursePolicy --model=Course
- php artisan make:policy LessonPolicy --model=Lesson
- php artisan tinker