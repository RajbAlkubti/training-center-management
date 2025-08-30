<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    Route::resource('courses', CourseController::class);

    // Instructor
    Route::get('dashboard/create-instructor', [UserController::class, 'createInstructor'])->name('instructor.create');
    Route::post('dashboard/create-instructor/store', [UserController::class, 'storeInstructor'])->name('instructor.store');

    // Categories
    Route::get('dashboard/create-category', [CategoryController::class, 'create'])->name('category.create');
    Route::post('dashboard/create-category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('dashboard/edit-category/{category}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('dashboard/update-category/{category}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('dashboard/delete-category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // User Edit & Update
    Route::get('dashboard/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('dashboard/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('dashboard/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Registrations
    Route::post('dashboard/registers/{id}/approve', [RegisterController::class, 'approve'])->name('register.approve');
    Route::post('dashboard/registers/{id}/reject', [RegisterController::class, 'reject'])->name('register.reject');

    // Course status actions
    Route::put('dashboard/complete-course/{course}', [CourseController::class, 'complete'])->name('course.complete');
    Route::put('dashboard/decomplete-course/{course}', [CourseController::class, 'deComplete'])->name('course.deComplete');
    Route::put('dashboard/archive-course/{course}', [CourseController::class, 'archive'])->name('course.archive');
    Route::put('dashboard/dearchive-course/{course}', [CourseController::class, 'deArchive'])->name('course.deArchive');
});