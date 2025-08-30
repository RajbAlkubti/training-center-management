<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;


class CourseDetailController extends Controller
{
    public function courseDetails($id)
    {
        $course = Course::findOrFail($id);

        if ($course->status === 'completed') {
            if(Auth::user()->user_type == 'client'){
                return redirect()->route('client.dashboard')->with('error', 'Access denied for completed courses.');
            } else {
                return redirect()->route('instructor.dashboard')->with('error', 'Access denied for completed courses.');
            }
        }

        return view('shared.course-details', compact('course'));
    }
}
