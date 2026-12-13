# Day 2 – Migrations, Models, Factories and Seeders

## Implementation

- Added trainer and learner roles to the users table.
- Created course and lesson migrations with foreign key constraints.
- Implemented Course and Lesson Eloquent models.
- Extended UserFactory with trainer and learner states.
- Created CourseFactory and LessonFactory with automatic foreign key assignments.
- Implemented DatabaseSeeder to populate the database.

## Generated Sample Data

- 5 trainers.
- 20 learners.
- 25 courses.
- 100 lessons.

## Concepts Covered

- Database migrations and schemas.
- Primary keys, foreign keys and constraints.
- Eloquent ORM and models.
- Mass assignment, Fillable, Hidden and casting.
- Factories, Faker and factory states.
- Database seeders.
- Laravel Tinker.

## Commands

- `php artisan migrate`
- `php artisan db:seed`
- `php artisan tinker`
