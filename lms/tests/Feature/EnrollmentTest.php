<?php

use App\Models\User;
use App\Models\Course;
use Laravel\Sanctum\Sanctum;


it('allows learners to enroll in courses', function () {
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

    $response = $this->postJson("/api/courses/{$course->id}/enroll");

    $response->assertStatus(200);

    $this->assertDatabaseHas('enrollments', [
        'user_id' => $learner->id,
        'course_id' => $course->id,
    ]);
});


it('prevents duplicate enrollments', function () {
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

    $this->postJson("/api/courses/{$course->id}/enroll")
        ->assertStatus(200);

    $this->postJson("/api/courses/{$course->id}/enroll")
        ->assertStatus(200);

    $this->assertDatabaseCount('enrollments', 1);
});


it('prevents trainers from enrolling in courses', function () {
    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->postJson("/api/courses/{$course->id}/enroll");

    $response->assertStatus(403);

    $this->assertDatabaseCount('enrollments', 0);
});

it('returns only courses the learner is enrolled in', function () {
    $learner = User::factory()->learner()->create();

    $courses = Course::factory()->count(2)->create();

    $otherCourse = Course::factory()->create();

    $learner->enrolledCourses()->attach($courses->modelKeys());

    Sanctum::actingAs($learner);

    $response = $this->getJson('/api/my-courses');

    $response->assertStatus(200);

    $response->assertJsonCount(2, 'data');

    $returnedIds = collect($response->json('data'))->pluck('id')->all();

    $this->assertEqualsCanonicalizing($courses->modelKeys(), $returnedIds);
});