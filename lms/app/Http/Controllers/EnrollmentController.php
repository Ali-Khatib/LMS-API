<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;    
use App\Models\Course;


class EnrollmentController extends Controller
{
    public function enroll(string $id, Request $request){

            $user=$request->user();

            abort_unless($user->isLearner(), 403);

            $course = Course::findOrFail($id);

            $user->enrolledCourses()->syncWithoutDetaching([$course->id]);

            return response()->json([  
                'message'=>'Successfully enrolled'],200);




    }
    
}
