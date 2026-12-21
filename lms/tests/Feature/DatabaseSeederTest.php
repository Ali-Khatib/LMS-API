<?php

use Illuminate\Support\Facades\DB;

it('generates realistic learning data', function () {
    $this->seed();

    $this->assertDatabaseCount('courses', 25);
    $this->assertDatabaseCount('lessons', 100);

    expect(DB::table('enrollments')->count())
        ->toBeGreaterThan(0);

    expect(DB::table('lesson_completions')->count())
        ->toBeGreaterThan(0);
});
