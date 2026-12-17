<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use Laravel\Sanctum\Sanctum;


it('calculates course progress correctly', function () {
    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    $lessons = Lesson::factory()->count(4)->create([
        'course_id' => $course->id,
    ]);

    $learner->enrolledCourses()->attach($course->id);

    $learner->completedLessons()->attach([
        $lessons[0]->id,
        $lessons[1]->id,
    ]);

    Sanctum::actingAs($learner);

    $response = $this->getJson("/api/courses/{$course->id}/progress");

    $response->assertStatus(200);

    $response->assertJson([
        'course_id' => $course->id,
        'total_lessons' => 4,
        'completed_lessons' => 2,
        'progress' => 50,
    ]);
});


it('prevents unenrolled learners from retrieving progress', function () {
    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    Sanctum::actingAs($learner);

    $response = $this->getJson("/api/courses/{$course->id}/progress");

    $response->assertStatus(403);
});



it('returns zero progress for courses without lessons', function () {
    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    $learner->enrolledCourses()->attach($course->id);

    Sanctum::actingAs($learner);

    $response = $this->getJson("/api/courses/{$course->id}/progress");

    $response->assertStatus(200);

    $response->assertJson([
        'total_lessons' => 0,
        'completed_lessons' => 0,
        'progress' => 0,
    ]);
});