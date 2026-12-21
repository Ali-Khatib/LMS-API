<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Gate;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Lesson::class);
        $lessons = Lesson::paginate(15);

        return LessonResource::collection($lessons);
    }

    /**
     * Store a newly created resource in storage.
     */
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
    public function show(string $id)
    {

        $lesson = Lesson::findOrFail($id);

        Gate::authorize('view', $lesson);

        return new LessonResource($lesson);

    }

    /**
     * Update the specified resource in storage.
     */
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
    public function destroy(string $id)
    {

        $lesson = Lesson::findOrFail($id);
        Gate::authorize('delete', $lesson);

        $lesson->delete();

        return response()->noContent();
    }
}
