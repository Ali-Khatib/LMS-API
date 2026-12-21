<?php

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('allows trainers to create courses', function () {
    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->postJson('/api/courses', [
        'title' => 'Python Fundamentals',
        'description' => 'Learn Python programming',
    ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('courses', [
        'title' => 'Python Fundamentals',
        'trainer_id' => $trainer->id,
    ]);

});

it('prevents learners from creating courses', function () {
    $learner = User::factory()->create([
        'role' => 'learner',
    ]);

    Sanctum::actingAs($learner);

    $response = $this->postJson('/api/courses', [
        'title' => 'Python Fundamentals',
        'description' => 'Learn Python programming',
    ]);

    $response->assertStatus(403);

    $this->assertDatabaseMissing('courses', [
        'title' => 'Python Fundamentals',
    ]);
});

it('prevents trainers from updating other trainers courses', function () {
    $owner = User::factory()->create([
        'role' => 'trainer',
    ]);

    $otherTrainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $owner->id,
    ]);

    Sanctum::actingAs($otherTrainer);

    $response = $this->patchJson("/api/courses/{$course->id}", [
        'title' => 'Unauthorized Update',
    ]);

    $response->assertStatus(403);

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'title' => $course->title,
    ]);
});

it('allows users to retrieve a specific course', function () {
    $learner = User::factory()->learner()->create();

    $course = Course::factory()->create();

    Sanctum::actingAs($learner);

    $response = $this->getJson("/api/courses/{$course->id}");

    $response->assertStatus(200);

    $response->assertJsonPath('data.id', $course->id);
    $response->assertJsonPath('data.title', $course->title);
});

it('returns 404 when a course does not exist', function () {
    $learner = User::factory()->learner()->create();

    Sanctum::actingAs($learner);

    $response = $this->getJson('/api/courses/999999');

    $response->assertStatus(404);
});

it('allows trainers to delete their own courses', function () {
    $trainer = User::factory()->trainer()->create();

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->deleteJson("/api/courses/{$course->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('courses', [
        'id' => $course->id,
    ]);
});

it('returns only lessons belonging to the requested course', function () {
    $learner = User::factory()->learner()->create();

    $course = Course::factory()->create();

    Lesson::factory()->count(3)->create([
        'course_id' => $course->id,
    ]);

    $otherLesson = Lesson::factory()->create();

    Sanctum::actingAs($learner);

    $response = $this->getJson("/api/courses/{$course->id}/lessons");

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'data');

    $response->assertJsonMissing([
        'id' => $otherLesson->id,
        'title' => $otherLesson->title,
    ]);
});

it('includes lessons when retrieving a specific course', function () {
    $learner = User::factory()->learner()->create();

    $course = Course::factory()->create();

    Lesson::factory()->count(4)->create([
        'course_id' => $course->id,
    ]);

    Sanctum::actingAs($learner);

    $response = $this->getJson("/api/courses/{$course->id}");

    $response->assertStatus(200);

    $response->assertJsonCount(4, 'data.lessons');
});
