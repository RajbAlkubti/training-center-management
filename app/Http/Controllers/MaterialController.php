<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class MaterialController extends Controller
{
    public function index()
    {
        // Logic to retrieve and return materials
        $materials = Material::all();
        return view('course-details', compact('materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_name' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:40240',
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $course = Course::findOrFail($request->course_id);

        $file = $request->file('file_name');
        $fileName = $file->getClientOriginalName();
        $destinationPath = public_path('assets/materials/' . $course->id);

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $fileName);

        $material = new Material();
        $material->course_id = $course->id;
        $material->file_name = $file->getClientOriginalName();
        $material->title = $request->title;
        $material->description = $request->description;
        $material->file_path = 'assets/materials/' . $course->id . '/' . $fileName;
        $material->save();

        Log::info('Material saved to DB:', ['id' => $material->id]);

        return redirect()->route('course.show', $course->id)->with('success', 'Material uploaded successfully!');
    }

    public function show(Material $material)
    {
        $user = Auth::user();
        $course = $material->course;

        return view('course-details', compact('material', 'course'));
    }

    public function update(Request $request, Material $material)
    {
        $user = Auth::user();
        $course = Course::findOrFail($request->course_id);

        $request->validate([
            'file_name' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:40240',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('file_name')) {
            if ($material->file_path && file_exists(public_path($material->file_path))) {
                unlink(public_path($material->file_path));
            }

            $file = $request->file('file_name');
            $fileName = $file->getClientOriginalName();
            $destinationPath = public_path('assets/materials/' . $course->id);

            $file->move($destinationPath, $fileName);

            $material->file_name = $file->getClientOriginalName();
            $material->file_path = 'assets/materials/' . $course->id . '/' . $fileName;
        }

        $material->title = $request->input('title');
        $material->description = $request->input('description');

        $material->save();

        return redirect()->route('course.show', $course->id)->with('success', 'Material updated successfully!');
    }

    public function edit(Material $material)
    {
        $course = $material->course;
        return view('instructor.edit-materials', compact('material', 'course'));
    }

    public function destroy(Material $material)
    {
        $courseId = $material->course_id;

        if ($material->file_path && file_exists(public_path($material->file_path))) {
            unlink(public_path($material->file_path));
        }

        $material->delete();

        return redirect()->back()->with('success', 'Material deleted successfully!');
    }
}
