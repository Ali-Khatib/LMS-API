<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use Laravel\Sanctum\Sanctum;

it('allows trainers to create lessons in their own courses', function () {
    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->postJson('/api/lessons', [
        'course_id' => $course->id,
        'title' => 'Python Variables',
        'content' => 'Introduction to variables',
    ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('lessons', [
        'course_id' => $course->id,
        'title' => 'Python Variables',
    ]);
});

it('prevents trainers from creating lessons in other trainers courses', function () {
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

    $response = $this->postJson('/api/lessons', [
        'course_id' => $course->id,
        'title' => 'Unauthorized Lesson',
        'content' => 'Testing ownership restrictions',
    ]);

    $response->assertStatus(403);

    $this->assertDatabaseMissing('lessons', [
        'course_id' => $course->id,
        'title' => 'Unauthorized Lesson',
    ]);
});

it('allows users to retrieve lessons', function () {
    $learner = User::factory()->learner()->create();

    $lesson = Lesson::factory()->create();

    Sanctum::actingAs($learner);

    $response = $this->getJson('/api/lessons');

    $response->assertStatus(200);

    $response->assertJsonFragment([
        'id' => $lesson->id,
        'title' => $lesson->title,
    ]);
});

it('allows users to retrieve a specific lesson', function () {
    $learner = User::factory()->learner()->create();

    $lesson = Lesson::factory()->create();

    Sanctum::actingAs($learner);

    $response = $this->getJson("/api/lessons/{$lesson->id}");

    $response->assertStatus(200);

    $response->assertJsonPath('data.id', $lesson->id);
    $response->assertJsonPath('data.title', $lesson->title);
});

it('returns 404 when a lesson does not exist', function () {
    $learner = User::factory()->learner()->create();

    Sanctum::actingAs($learner);

    $response = $this->getJson('/api/lessons/999999');

    $response->assertStatus(404);
});

it('allows trainers to update their own lessons', function () {
    $trainer = User::factory()->trainer()->create();

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->patchJson("/api/lessons/{$lesson->id}", [
        'title' => 'Updated Lesson',
        'content' => 'Updated lesson content',
    ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('lessons', [
        'id' => $lesson->id,
        'title' => 'Updated Lesson',
    ]);
});

it('prevents trainers from updating other trainers lessons', function () {
    $owner = User::factory()->trainer()->create();

    $otherTrainer = User::factory()->trainer()->create();

    $course = Course::factory()->create([
        'trainer_id' => $owner->id,
    ]);

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
    ]);

    Sanctum::actingAs($otherTrainer);

    $response = $this->patchJson("/api/lessons/{$lesson->id}", [
        'title' => 'Unauthorized Update',
        'content' => 'Unauthorized content',
    ]);

    $response->assertStatus(403);

    $this->assertDatabaseHas('lessons', [
        'id' => $lesson->id,
        'title' => $lesson->title,
    ]);
});



it('allows trainers to delete their own lessons', function () {
    $trainer = User::factory()->trainer()->create();

    $course = Course::factory()->create([
        'trainer_id' => $trainer->id,
    ]);

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->deleteJson("/api/lessons/{$lesson->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('lessons', [
        'id' => $lesson->id,
    ]);
});


it('prevents trainers from deleting other trainers lessons', function () {
    $owner = User::factory()->trainer()->create();

    $otherTrainer = User::factory()->trainer()->create();

    $course = Course::factory()->create([
        'trainer_id' => $owner->id,
    ]);

    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
    ]);

    Sanctum::actingAs($otherTrainer);

    $response = $this->deleteJson("/api/lessons/{$lesson->id}");

    $response->assertStatus(403);

    $this->assertDatabaseHas('lessons', [
        'id' => $lesson->id,
    ]);
});