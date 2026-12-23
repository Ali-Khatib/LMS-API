<?php

use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('issues an access token and refresh token upon login', function () {
    $learner = User::factory()->learner()->create([
        'password' => Hash::make('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password123',
    ]);

    $response->assertStatus(200);

    $response->assertJsonStructure([
        'user',
        'token',
        'refresh_token',
    ]);

    $this->assertDatabaseHas('refresh_tokens', [
        'user_id' => $learner->id,
        'token_hash' => hash('sha256', $response->json('refresh_token')),
    ]);
});

it('issues an access token and refresh token upon registration', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Test Learner',
        'email' => 'learner@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'learner',
    ]);

    $response->assertStatus(201);

    $response->assertJsonStructure([
        'user',
        'token',
        'refresh_token',
    ]);

    $this->assertDatabaseHas('refresh_tokens', [
        'user_id' => $response->json('user.id'),
        'token_hash' => hash('sha256', $response->json('refresh_token')),
    ]);
});

it('generates new tokens when refreshing', function () {
    $learner = User::factory()->learner()->create();

    $tokens = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password',
    ])->assertStatus(200)->json();

    $response = $this->postJson('/api/refresh', [
        'refresh_token' => $tokens['refresh_token'],
    ]);

    $response->assertStatus(200);

    expect($response->json('token'))
        ->not->toBe($tokens['token']);

    expect($response->json('refresh_token'))
        ->not->toBe($tokens['refresh_token']);
});

it('prevents reuse of old refresh tokens', function () {
    $learner = User::factory()->learner()->create();

    $tokens = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password',
    ])->assertStatus(200)->json();

    $this->postJson('/api/refresh', [
        'refresh_token' => $tokens['refresh_token'],
    ])->assertStatus(200);

    $this->postJson('/api/refresh', [
        'refresh_token' => $tokens['refresh_token'],
    ])->assertStatus(401);
});

it('invalidates old access tokens after refreshing', function () {
    $learner = User::factory()->learner()->create();

    $tokens = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password',
    ])->assertStatus(200)->json();

    $response = $this->postJson('/api/refresh', [
        'refresh_token' => $tokens['refresh_token'],
    ])->assertStatus(200);

    $this->withToken($tokens['token'])
        ->getJson('/api/user')
        ->assertStatus(401);

    app('auth')->forgetGuards();

    $this->withToken($response->json('token'))
        ->getJson('/api/user')
        ->assertStatus(200);
});

it('expires access tokens after 60 minutes', function () {
    $learner = User::factory()->learner()->create();

    $tokens = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password',
    ])->assertStatus(200)->json();

    expect(config('sanctum.expiration'))->toBe(60);

    $this->withToken($tokens['token'])
        ->getJson('/api/user')
        ->assertStatus(200);

    $this->travel(61)->minutes();

    app('auth')->forgetGuards();

    $this->withToken($tokens['token'])
        ->getJson('/api/user')
        ->assertStatus(401);
});

it('expires refresh tokens after seven days', function () {
    $learner = User::factory()->learner()->create();

    $tokens = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password',
    ])->assertStatus(200)->json();

    $this->travelTo(now()->addDays(7)->addSecond());

    $this->postJson('/api/refresh', [
        'refresh_token' => $tokens['refresh_token'],
    ])->assertStatus(401);
});

it('preserves the original refresh token expiration date', function () {
    $learner = User::factory()->learner()->create();

    $tokens = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password',
    ])->assertStatus(200)->json();

    $originalToken = RefreshToken::where(
        'token_hash',
        hash('sha256', $tokens['refresh_token'])
    )->firstOrFail();

    $originalExpiration = $originalToken->expires_at;

    $this->travel(1)->day();

    $response = $this->postJson('/api/refresh', [
        'refresh_token' => $tokens['refresh_token'],
    ])->assertStatus(200);

    $newToken = RefreshToken::where(
        'token_hash',
        hash('sha256', $response->json('refresh_token'))
    )->firstOrFail();

    expect($newToken->expires_at->equalTo($originalExpiration))
        ->toBeTrue();
});

it('revokes access and refresh tokens upon logout', function () {
    $learner = User::factory()->learner()->create();

    $tokens = $this->postJson('/api/login', [
        'email' => $learner->email,
        'password' => 'password',
    ])->assertStatus(200)->json();

    $this->withToken($tokens['token'])
        ->postJson('/api/logout')
        ->assertStatus(200);

    app('auth')->forgetGuards();

    $this->getJson('/api/user')
        ->assertStatus(401);

    $this->postJson('/api/refresh', [
        'refresh_token' => $tokens['refresh_token'],
    ])->assertStatus(401);

    $this->assertDatabaseMissing('refresh_tokens', [
        'token_hash' => hash('sha256', $tokens['refresh_token']),
    ]);
});
