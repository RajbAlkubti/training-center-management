<?php

namespace App\Http\Controllers;

use App\Models\Register;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


use App\Models\Course;

class RegisterController extends Controller
{
    public function store($id)
    {
        Register::create([
            'user_id' => Auth::user()->id,
            'course_id' => $id,
        ]);

        return redirect()->back()->with('success', 'You have successfully enrolled in the course.');
    }

    public function approve($id)
    {
        $registration = Register::findOrFail($id);
        $registration->status = 'approved';
        $registration->save();

        return redirect()->back()->with('success', 'Registration approved.');
    }

    public function reject($id)
    {
        $registration = Register::findOrFail($id);
        $registration->status = 'rejected';
        $registration->save();

        return redirect()->back()->with('success', 'Registration rejected.');
    }
}
