<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;



#[Fillable(['trainer_id', 'title', 'description'])]
class Course extends Model
{
    use HasFactory;

    public function trainer(): BelongsTo
    {
    return $this->belongsTo(User::class, 'trainer_id');
    }
    public function courses(): HasMany
    {
    return $this->hasMany(Lesson::class, 'course_id');
    }

    public function learners(): BelongsToMany
    {
    return $this->belongsToMany(User::class, 'enrollments')
        ->withTimestamps();
    }

    public function lessons()
{
    return $this->hasMany(Lesson::class, 'course_id');
}

}