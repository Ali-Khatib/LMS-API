<?php

use App\Models\User;
use App\Models\Course;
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