<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Gate;
use OpenApi\Spec as OAS;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[OAS\Operation\Get(
        path: '/api/lessons',
        summary: 'Retrieve paginated lessons',
        tags: ['Lessons'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Query(
                name: 'page',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(
                response: 200,
                description: 'Paginated lesson list',
                content: new OAS\MediaType\Json(
                    type: 'object',
                    properties: [
                        new OAS\Property(
                            property: 'data',
                            schema: new OAS\Schema(
                                type: 'array',
                                items: new OAS\Schema(ref: '#/components/schemas/Lesson')
                            )
                        ),
                        new OAS\Property(property: 'links', schema: new OAS\Schema(type: 'object')),
                        new OAS\Property(property: 'meta', schema: new OAS\Schema(type: 'object')),
                    ]
                )
            ),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index()
    {
        Gate::authorize('viewAny', Lesson::class);
        $lessons = Lesson::paginate(15);

        return LessonResource::collection($lessons);
    }

    /**
     * Store a newly created resource in storage.
     */
    #[OAS\Operation\Post(
        path: '/api/lessons',
        summary: 'Create a lesson',
        description: 'Only the course owner can create lessons.',
        tags: ['Lessons'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        requestBody: new OAS\RequestBody(
            required: true,
            content: new OAS\MediaType\Json(
                type: 'object',
                required: ['course_id', 'title', 'content'],
                properties: [
                    new OAS\Property(
                        property: 'course_id',
                        schema: new OAS\Schema(type: 'integer')
                    ),
                    new OAS\Property(
                        property: 'title',
                        schema: new OAS\Schema(type: 'string', maxLength: 255)
                    ),
                    new OAS\Property(
                        property: 'content',
                        schema: new OAS\Schema(type: 'string')
                    ),
                ]
            )
        ),
        responses: [
            new OAS\Response(
                response: 201,
                description: 'Lesson created',
                content: new OAS\MediaType\Json(
                    type: 'object',
                    properties: [
                        new OAS\Property(
                            property: 'data',
                            schema: new OAS\Schema(ref: '#/components/schemas/Lesson')
                        ),
                    ]
                )
            ),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Forbidden'),
            new OAS\Response(response: 422, description: 'Validation failed'),
        ]
    )]
    public function store(StoreLessonRequest $request)
    {
        $course = Course::findOrFail($request->validated()['course_id']);

        Gate::authorize('create', [Lesson::class, $course]);
        $lesson = $course->lessons()->create($request->validated());

        return new LessonResource($lesson)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    #[OAS\Operation\Get(
        path: '/api/lessons/{lesson}',
        summary: 'Retrieve a specific lesson',
        tags: ['Lessons'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'lesson',
                description: 'Lesson ID',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(
                response: 200,
                description: 'Lesson retrieved',
                content: new OAS\MediaType\Json(
                    type: 'object',
                    properties: [
                        new OAS\Property(
                            property: 'data',
                            schema: new OAS\Schema(ref: '#/components/schemas/Lesson')
                        ),
                    ]
                )
            ),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 404, description: 'Lesson not found'),
        ]
    )]
    public function show(string $id)
    {

        $lesson = Lesson::findOrFail($id);

        Gate::authorize('view', $lesson);

        return new LessonResource($lesson);

    }

    /**
     * Update the specified resource in storage.
     */
    #[OAS\Operation(
        path: '/api/lessons/{lesson}',
        methods: [OAS\HttpMethod::Put, OAS\HttpMethod::Patch],
        operationId: '{method}Lesson',
        summary: 'Update a lesson',
        description: 'Only the associated course owner can update the lesson.',
        tags: ['Lessons'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'lesson',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        requestBody: new OAS\RequestBody(
            required: true,
            content: new OAS\MediaType\Json(
                type: 'object',
                properties: [
                    new OAS\Property(
                        property: 'title',
                        schema: new OAS\Schema(type: 'string', maxLength: 255)
                    ),
                    new OAS\Property(
                        property: 'content',
                        schema: new OAS\Schema(type: 'string')
                    ),
                ]
            )
        ),
        responses: [
            new OAS\Response(
                response: 200,
                description: 'Lesson Updated',
                content: new OAS\MediaType\Json(
                    type: 'object',
                    properties: [
                        new OAS\Property(
                            property: 'data',
                            schema: new OAS\Schema(ref: '#/components/schemas/Lesson')
                        ),
                    ]
                )
            ),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Forbidden'),
            new OAS\Response(response: 404, description: 'Lesson not found'),
            new OAS\Response(response: 422, description: 'Validation failed'),
        ]
    )]
    public function update(UpdateLessonRequest $request, string $id)
    {

        $lesson = Lesson::findOrFail($id);

        Gate::authorize('update', $lesson);

        $lesson->update($request->validated());

        return new LessonResource($lesson);

    }

    /**
     * Remove the specified resource from storage.
     */
    #[OAS\Operation\Delete(
        path: '/api/lessons/{lesson}',
        summary: 'Delete a lesson',
        description: 'Only the associated course owner can delete the lesson.',
        tags: ['Lessons'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'lesson',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(response: 204, description: 'Lesson deleted'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Forbidden'),
            new OAS\Response(response: 404, description: 'Lesson not found'),
        ]
    )]
    public function destroy(string $id)
    {

        $lesson = Lesson::findOrFail($id);
        Gate::authorize('delete', $lesson);

        $lesson->delete();

        return response()->noContent();
    }
}
