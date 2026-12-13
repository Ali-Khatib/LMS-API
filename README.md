# Day 3 – Eloquent Relationships and Course Enrollment

## Implementation

- Implemented relationships between trainers, courses and lessons.
- Used hasMany() and belongsTo() for one-to-many relationships.
- Created an enrollments pivot table with foreign key constraints.
- Added a composite unique constraint to prevent duplicate enrollments.
- Implemented many-to-many relationships between learners and courses.
- Tested enrollment operations using Laravel Tinker.

## Concepts Covered

- Eloquent relationships.
- One-to-many and many-to-many relationships.
- Pivot tables and composite unique constraints.
- hasMany(), belongsTo() and belongsToMany().
- attach(), detach(), sync() and syncWithoutDetaching().
- Relationship methods versus dynamic relationship properties.

## Commands

- `php artisan make:migration create_enrollments_table`
- `php artisan migrate`
- `php artisan tinker`