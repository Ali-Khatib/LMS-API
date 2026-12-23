<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use OpenApi\Spec as OAS;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[OAS\Operation\Get(
        path: '/api/courses',
        summary: 'Browse and filter courses',
        tags: ['Courses'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Query(
                name: 'search',
                description: 'Search courses by title',
                schema: new OAS\Schema(type: 'string')
            ),
            new OAS\Parameter\Query(
                name: 'trainer_id',
                description: 'Filter by trainer ID',
                schema: new OAS\Schema(type: 'integer')
            ),
            new OAS\Parameter\Query(
                name: 'page',
                description: 'Page number',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(
                response: 200,
                description: 'Paginated course list',
                content: new OAS\MediaType\Json(
                    type: 'object',
                    properties: [
                        new OAS\Property(
                            property: 'data',
                            schema: new OAS\Schema(
                                type: 'array',
                                items: new OAS\Schema(ref: '#/components/schemas/Course')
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
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Course::class);
        $query = Course::with('trainer');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->query('search').'%');

        }

        if ($request->filled('trainer_id')) {
            $query->where('trainer_id', $request->query('trainer_id'));
        }

        $courses = $query->orderBy('id')->paginate(15)->withQueryString();

        return CourseResource::collection($courses);
    }

    #[OAS\Operation\Post(
        path: '/api/courses',
        summary: 'Create a course',
        description: 'Trainer only. Ownership is assigned automatically.',
        tags: ['Courses'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        requestBody: new OAS\RequestBody(
            required: true,
            content: new OAS\MediaType\Json(
                type: 'object',
                required: ['title', 'description'],
                properties: [
                    new OAS\Property(
                        property: 'title',
                        schema: new OAS\Schema(type: 'string', maxLength: 255)
                    ),
                    new OAS\Property(
                        property: 'description',
                        schema: new OAS\Schema(type: 'string')
                    ),
                ]
            )
        ),
        responses: [
            new OAS\Response(
                response: 201,
                description: 'Course created',
                content: new OAS\MediaType\Json(
                    type: 'object',
                    properties: [
                        new OAS\Property(
                            property: 'data',
                            schema: new OAS\Schema(ref: '#/components/schemas/Course')
                        ),
                    ]
                )
            ),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Forbidden'),
            new OAS\Response(response: 422, description: 'Validation failed'),
        ]
    )]

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        Gate::authorize('create', Course::class);

        $course = $request->user()->courses()->create($request->validated());

        return new CourseResource($course)
            ->response()
            ->setStatusCode(201);

    }

    /**
     * Display the specified resource.
     */
    #[OAS\Operation\Get(
        path: '/api/courses/{course}',
        summary: 'Retrieve a specific course',
        tags: ['Courses'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'course',
                description: 'Course ID',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(
                response: 200, description: 'Course retrieved', content: new OAS\MediaType\Json(type: 'object',
                    properties: [new OAS\Property(property: 'data', schema: new OAS\Schema(ref: '#/components/schemas/Course'))])),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function show(string $id)
    {

        $course = Course::with(['trainer', 'lessons'])->findOrFail($id);
        Gate::authorize('view', $course);

        return new CourseResource($course);

    }

    /**
     * Update the specified resource in storage.
     */
    #[OAS\Operation(
        path: '/api/courses/{course}',
        methods: [OAS\HttpMethod::Put, OAS\HttpMethod::Patch],
        operationId: '{method}Course',
        summary: 'Update a course',
        description: 'Only the course owner can update it.',
        tags: ['Courses'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'course',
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
                        property: 'description',
                        schema: new OAS\Schema(type: 'string')
                    ),
                ]
            )
        ),
        responses: [
            new OAS\Response(response: 200, description: 'Course updated'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Forbidden'),
            new OAS\Response(response: 404, description: 'Course not found'),
            new OAS\Response(response: 422, description: 'Validation failed'),
        ]
    )]
    public function update(UpdateCourseRequest $request, string $id)
    {

        $course = Course::findOrFail($id);
        Gate::authorize('update', $course);
        $course->update($request->validated());

        return new CourseResource($course);

    }

    /**
     * Remove the specified resource from storage.
     */
    #[OAS\Operation\Delete(
        path: '/api/courses/{course}',
        summary: 'Delete a course',
        description: 'Only the course owner can delete it.',
        tags: ['Courses'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        parameters: [
            new OAS\Parameter\Path(
                name: 'course',
                schema: new OAS\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAS\Response(response: 204, description: 'Course deleted'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 403, description: 'Forbidden'),
            new OAS\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        Gate::authorize('delete', $course);
        $course->delete();

        return response()->noContent();
    }

    #[OAS\Operation\Get(
        path: '/api/courses/{id}/lessons',
        summary: 'Retrieve lessons belonging to a course',
        tags: ['Courses'],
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
            new OAS\Response(response: 200, description: 'Course lessons retrieved'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
            new OAS\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function lessons(string $id)
    {
        $course = Course::findOrFail($id);

        Gate::authorize('view', $course);

        $lessons = $course->lessons()->get();

        return LessonResource::collection($lessons);
    }
}
