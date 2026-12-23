<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;
use OpenApi\Spec as OAS;

class LessonCompletionController extends Controller
{
    #[OAS\Operation\Post(
        path: '/api/lessons/{id}/complete',
        summary: 'Mark a lesson as completed',
        description: 'Requires enrollment in the associated course.',
        tags: ['Lesson Completion'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'id',
                description: 'Lesson ID',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(response: 200, description: 'Lesson marked as completed'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Enrollment or permission required'),
            new OAS\Response(response: 404, description: 'Lesson not found'),
        ]
    )]
    public function complete(Request $request, string $id)
    {
        $user = $request->user();

        $lesson = Lesson::findOrFail($id);

        $isEnrolled = $user->enrolledCourses()
            ->where('course_id', $lesson->course_id)
            ->exists();

        abort_unless($isEnrolled, 403);

        $user->completedLessons()->syncWithoutDetaching([$lesson->id]);

        return response()->json([
            'message' => 'Lesson Completed Successfully'], 200);
    }
}
