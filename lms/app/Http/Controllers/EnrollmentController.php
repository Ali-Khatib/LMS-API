<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use App\Jobs\EnrollmentConfirmationJob;
use App\Models\Course;
use Illuminate\Http\Request;
use OpenApi\Spec as OAS;

class EnrollmentController extends Controller
{
    #[OAS\Operation\Post(
        path: '/api/courses/{id}/enroll',
        summary: 'Enroll in a course',
        description: 'Learner only. New enrollments queue a confirmation email.',
        tags: ['Enrollment'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'id',
                description: 'Course ID',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(response: 201, description: 'Enrollment created'),
            new OAS\Response(response: 200, description: 'Already enrolled'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Learner access required'),
            new OAS\Response(response: 404, description: 'Course not found'),
        ]
    )]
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

    #[OAS\Operation\Get(
        path: '/api/my-courses',
        summary: 'Retrieve enrolled courses',
        description: 'Returns courses belonging to the authenticated learner.',
        tags: ['Enrollment'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        responses: [
            new OAS\Response(response: 200, description: 'Enrolled courses retrieved'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Learner access required'),
        ]
    )]
    public function myCourses(Request $request)
    {
        $user = $request->user();

        $courses = $user->enrolledCourses()->with('trainer')->get();

        return CourseResource::collection($courses);
    }
}
