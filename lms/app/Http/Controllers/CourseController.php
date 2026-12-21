<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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
    public function show(string $id)
    {

        $course = Course::with(['trainer', 'lessons'])->findOrFail($id);
        Gate::authorize('view', $course);

        return new CourseResource($course);

    }

    /**
     * Update the specified resource in storage.
     */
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
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        Gate::authorize('delete', $course);
        $course->delete();

        return response()->noContent();
    }

    public function lessons(string $id)
    {
        $course = Course::findOrFail($id);

        Gate::authorize('view', $course);

        $lessons = $course->lessons()->get();

        return LessonResource::collection($lessons);
    }
}
