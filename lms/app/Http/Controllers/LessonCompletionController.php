<?php

namespace App\Http\Controllers;
use App\Models\Lesson;


use Illuminate\Http\Request;

class LessonCompletionController extends Controller
{
    public function complete(Request $request, String $id){
         $user=$request->user();
         abort_unless($user->isLearner(),403);
         $lesson= Lesson::findOrFail($id);

         $isEnrolled=$user->enrolledCourses()
         ->where("course_id", $lesson->course_id)
         ->exists();

         abort_unless($isEnrolled, 403);

         $user->completedLessons()->syncWithoutDetaching([$lesson->id]);

         return response()->json([
            'message'=>'Lesson Completed Successfully'],200);
    }
}
