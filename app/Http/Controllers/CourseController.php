<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Register;
use Illuminate\Support\Facades\Auth;


class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('client.courses', compact('courses'));
    }


    public function create()
    {        
        $instructors = User::where('user_type', 'instructor')->get();
        $categories = Category::all();
        return view('admin.create-course', compact('instructors', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
            'fee' => 'required|numeric|min:0',
            'category_id' => 'required|string',
            'is_public' => 'required|boolean',
            'capacity' => 'nullable|integer|min:1',
        ]);

        Course::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'location' => $data['location'],
            'instructor_id' => $data['instructor_id'],
            'fee' => $data['fee'],
            'category_id' => $data['category_id'],
            'is_public' => $data['is_public'],
            'capacity' => $data['capacity'] ?? null,
        ]);
        return redirect()->route('admin.dashboard');
    }

    public function show($id)
    {
        $course = Course::find($id); // Fetch course by id
        return view('admin.edit-course', compact('course')); // Pass $course to the view
    }

    public function publicIndex()
    {
        $userId = Auth::user()->id;

        $enrolledCourseIds = Register::where('user_id', $userId)
                                ->where('status', 'approved')->pluck('course_id')->toArray();

        $courses = Course::where('is_public', true)
                    ->whereNotIn('id', $enrolledCourseIds)
                    ->where('status', '!=', 'completed')->get();

        $categories = Category::whereHas('courses', function ($query) {
            $query->where('is_public', true)
            ->where('status', '!=', 'completed');
        })->get();

        $instructors = User::where('user_type', 'instructor')->whereHas('instructedCourses', function ($query) {
            $query->where('is_public', true)
            ->where('status', '!=', 'completed');
        })->get();

        return view('client.courses', compact('courses', 'categories', 'instructors'));
    }

    public function filter(Request $request)
    {
        $userId = Auth::user()->id;

        $enrolledCourseIds = Register::where('user_id', $userId)->where('status', 'approved')
                                    ->pluck('course_id')
                                    ->toArray();

        $query = Course::query()->where('is_public', true)->whereNotIn('id', $enrolledCourseIds)
                                    ->where('status', '!=', 'completed'); 

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('category')) {
            $categoryId = $request->category;
            $query->where('category_id', $categoryId);
        }

        if ($request->filled('instructor')) {
            $instructorId = $request->instructor;
            $query->where('instructor_id', $instructorId);
        }

        $courses = $query->get();

        return view('partials.course-grid', compact('courses'));
    }


    public function edit(Course $course)
    {
        $instructors = User::where('user_type', 'instructor')->get();
        $categories = Category::all();
        return view('admin.edit-course', compact('course', 'instructors', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
            'fee' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_public' => 'required|boolean',
            'capacity' => 'nullable|integer|min:1',
        ]);

        $course->update($data);
        return redirect()->route('admin.dashboard')->with('success', 'Course updated successfully.');
    }

    public function complete($id)
    {
        $course = Course::findOrFail($id);
        $course->status = 'completed';
        $course->save();
        return redirect()->route('admin.dashboard')->with('success', 'Course set as Completed.');
    }

    public function deComplete($id)
    {
        $course = Course::findOrFail($id);
        $course->status = 'active';
        $course->archived = false;
        $course->save();
        return redirect()->route('admin.dashboard')->with('success', 'Course set as Active again.');
    }

    public function archive($id)
    {
        $course = Course::findOrFail($id);
        $course->archived = true;
        $course->save();
        return redirect()->route('admin.dashboard')->with('success', 'Course Archived.');
    }
    public function deArchive($id)
    {
        $course = Course::findOrFail($id);
        $course->archived = false;
        $course->save();
        return redirect()->route('admin.dashboard')->with('success', 'Course removed from Archive.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.dashboard');
    }
}
