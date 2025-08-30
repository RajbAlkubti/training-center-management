<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseDetailController;
use App\Http\Controllers\DashboardController;

Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/client/dashboard', [DashboardController::class, 'clientDashboard'])->name('client.dashboard');

    Route::get('/courses', [CourseController::class, 'publicIndex'])->name('client.courses.index');
    Route::get('/courses/filter', [CourseController::class, 'filter'])->name('courses.filter');


    Route::post('courses/course-details/enroll/{id}', [RegisterController::class, 'store'])->name('register.store');

    Route::post('/comments/{id}', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{id}/edit', [CommentController::class, 'update'])->name('comments.update');
});