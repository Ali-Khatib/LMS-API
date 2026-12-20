<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Http\Resources\LessonResource;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lessons=Lesson::all();
        return LessonResource::collection($lessons);
       #return response()->json($lessons);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLessonRequest $request)
    {
        #$lesson=Lesson::create ($request->only(['course_id', 'title', 'content']) );
       #return response()->json($lesson,201);
        $lesson=Lesson::create ($request->validated());
       return new LessonResource($lesson)
       ->response()
       ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lesson=Lesson::findOrNew($id);
        return new LessonResource($lesson);
        
       #return response()->json($lesson);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLessonRequest $request, string $id)
    {

        $lesson=Lesson::findOrFail($id);
        $lesson->update($request->validated());
        #$lesson->update($request->only(['course_id','title','content']) );

        return new LessonResource($lesson);
       #return response()->json($lesson,200);

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lesson=Lesson::findOrFail($id);

        $lesson->delete();
    }
}
