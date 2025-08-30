<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\Register;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $courses = Course::all();
        $users = User::all();
        $registers = Register::all();
        $categories = Category::withCount('courses')->get();
        return view('admin.dashboard', compact('courses','users', 'registers','categories'));
    }

    public function clientDashboard()
    {
        $user = Auth::user();

        $courses = $user->courses()
            ->wherePivot('status', 'approved')
            ->get();

        return view('client.dashboard', compact('courses'));
    }

    public function instructorDashboard()
    {
        $instructorId = Auth::id();

        $courses = Course::where('instructor_id', $instructorId)
            ->withCount(['registrations as enrolled_count' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->get();

        $courseIds = $courses->pluck('id')->toArray();

        $registrations = Register::whereIn('course_id', $courseIds)
                        ->where('status', 'approved')
                        ->get();

        $studentIds = $registrations->pluck('user_id')->unique()->toArray();

        $students = User::whereIn('id', $studentIds)->get();

        return view('instructor.dashboard', compact('courses', 'students'));
    }
}
