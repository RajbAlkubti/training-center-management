<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\CourseController;
use App\Models\Course;
use App\Http\Controllers\DashboardController;


Route::middleware(['auth', 'role:instructor'])->group(function () {

    Route::get('/instructor/dashboard', [DashboardController::class, 'instructorDashboard'])->name('instructor.dashboard');

    Route::get('dashboard/upload-material/{course}', function (Course $course) {
        return view('instructor.upload-materials', compact('course'));
    })->name('instructor.materials.upload.form');

    Route::post('dashboard/upload-material', [MaterialController::class, 'store'])->name('instructor.materials.upload');

    Route::get('dashboard/materials/{material}/edit', [MaterialController::class, 'edit'])->name('instructor.materials.edit');

    Route::put('dashboard/materials/{material}', [MaterialController::class, 'update'])->name('instructor.materials.update');

    Route::delete('dashboard/materials/{material}', [MaterialController::class, 'destroy'])->name('instructor.materials.destroy');

});