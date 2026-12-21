<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use App\Jobs\EnrollmentConfirmationJob;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function enroll(string $id, Request $request)
    {

        $user = $request->user();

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
            'message' => 'Enrollment successful', ], ! empty($result['attached']) ? 201 : 200);
    }

    public function myCourses(Request $request)
    {
        $user = $request->user();

        $courses = $user->enrolledCourses()->with('trainer')->get();

        return CourseResource::collection($courses);
    }
}
