<?php

use App\Models\User;
use App\Models\Course;
use Laravel\Sanctum\Sanctum;


it('allows users to search for courses by title', function () {
    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    Course::factory()->create([
        'trainer_id' => $trainer->id,
        'title' => 'Advanced Python',
    ]);

    Course::factory()->create([
        'trainer_id' => $trainer->id,
        'title' => 'Java Fundamentals',
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->getJson('/api/courses?search=Python');

    $response->assertStatus(200);

    $response->assertJsonCount(1, 'data');

    $response->assertJsonPath('data.0.title', 'Advanced Python');
});

it('allows users to filter courses by trainer', function () {
    $trainer1 = User::factory()->create([
        'role' => 'trainer',
    ]);

    $trainer2 = User::factory()->create([
        'role' => 'trainer',
    ]);

    Course::factory()->count(3)->create([
        'trainer_id' => $trainer1->id,
    ]);

    Course::factory()->count(2)->create([
        'trainer_id' => $trainer2->id,
    ]);

    Sanctum::actingAs($trainer1);

    $response = $this->getJson(
        "/api/courses?trainer_id={$trainer1->id}"
    );

    $response->assertStatus(200);

    $response->assertJsonCount(3, 'data');

    foreach ($response->json('data') as $course) {
        expect($course['trainer_id'])->toBe($trainer1->id);
    }
});

it('paginates courses correctly', function () {
    $trainer = User::factory()->create([
        'role' => 'trainer',
    ]);

    Course::factory()->count(20)->create([
        'trainer_id' => $trainer->id,
    ]);

    Sanctum::actingAs($trainer);

    $response = $this->getJson('/api/courses?page=1');

    $response->assertStatus(200);

    $response->assertJsonCount(15, 'data');

    $response->assertJsonPath('meta.total', 20);

    $response->assertJsonPath('meta.last_page', 2);

    $secondPage = $this->getJson('/api/courses?page=2');

    $secondPage->assertStatus(200);

    $secondPage->assertJsonCount(5, 'data');
});