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