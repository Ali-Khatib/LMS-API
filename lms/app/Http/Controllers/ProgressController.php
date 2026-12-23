<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use OpenApi\Spec as OAS;

class ProgressController extends Controller
{
    #[OAS\Operation\Get(
        path: '/api/courses/{id}/progress',
        summary: 'Retrieve course progress',
        description: 'Returns completed lessons, total lessons and learning progress.',
        tags: ['Progress'],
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
            new OAS\Response(
                response: 200,
                description: 'Progress retrieved',
                content: new OAS\MediaType\Json(
                    type: 'object',
                    properties: [
                        new OAS\Property(
                            property: 'course_id',
                            schema: new OAS\Schema(type: 'integer')
                        ),
                        new OAS\Property(
                            property: 'total_lessons',
                            schema: new OAS\Schema(type: 'integer')
                        ),
                        new OAS\Property(
                            property: 'completed_lessons',
                            schema: new OAS\Schema(type: 'integer')
                        ),
                        new OAS\Property(
                            property: 'progress',
                            schema: new OAS\Schema(type: 'number', minimum: 0, maximum: 100)
                        ),
                    ]
                )
            ),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Enrollment or permission required'),
            new OAS\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function show(Request $request, string $id)
    {
        $user = $request->user();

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
