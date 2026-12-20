<?php

namespace App\Http\Controllers;

use App\Jobs\EnrollmentConfirmationJob;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Resources\CourseResource;

class EnrollmentController extends Controller
{
    public function enroll(string $id, Request $request)
    {

        $user = $request->user();

        abort_unless($user->isLearner(), 403);

        $course = Course::findOrFail($id);

        $result = $user->enrolledCourses()->syncWithoutDetaching([$course->id]);

        if (! empty($result['attached'])) {
            EnrollmentConfirmationJob::dispatch(
                $user->email,
                $user->name,
                $course->title
            );
        }

        return response()->json([
            'message' => 'Successfully enrolled'], 200);

    }

    public function myCourses(Request $request)
    {
    $user = $request->user();

    abort_unless($user->isLearner(), 403);

    $courses = $user->enrolledCourses()->with('trainer')->get();

    return CourseResource::collection($courses);
    }
}
