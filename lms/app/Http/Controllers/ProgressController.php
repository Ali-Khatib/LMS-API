<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function show(Request $request, string $id)
    {
        $user = $request->user();

        abort_unless($user->isLearner(), 403);

        $course = Course::findOrFail($id);

        $isEnrolled = $user->enrolledCourses()
            ->where('courses.id', $course->id)
            ->exists();

        abort_unless($isEnrolled, 403);

        $totalLessons = $course->lessons()->count();

        $completedLessons = $user->completedLessons()
            ->where('lessons.course_id', $course->id)
            ->count();

        $progress = $totalLessons > 0
            ? round(($completedLessons / $totalLessons) * 100, 2)
            : 0;

         return response()->json([
            'course_id' => $course->id,
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'progress' => $progress,
        ]);

 

    }
}
