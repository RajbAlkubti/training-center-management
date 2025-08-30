<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

use App\Http\Controllers\CommentController;
use App\Http\Controllers\CourseDetailController;

require 'instructor.php';
require 'client.php';
require 'admin.php';

Route::get('/course-details', function () {
    return view('shared.course-details');
});


Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('shared.login');
    });
    Route::post('/login', [UserController::class, 'login'])->name('login');


    Route::get('/register', function () {
        return view('shared.register');
    });
    Route::post('/register', [UserController::class, 'register']);
    
    Route::get('/', function () {
        return view('shared.login');
    });
});

Route::middleware(['auth', 'role:instructor,client'])->group(function () {
    Route::get('/courses/{id}', [CourseDetailController::class, 'courseDetails'])->name('course.show');

    Route::get('/setting', function () {
        return view('shared.setting');
    });
    Route::get('/shared.setting', [UserController::class, 'settingsView'])->name('setting');
    Route::put('/shared.setting', [UserController::class, 'updateSettings'])->name('update');

    Route::delete('comments/{id}/destroy', [CommentController::class, 'destroy'])->name('comments.destroy');
});


Route::post('/logout', [UserController::class, 'logout'])->name('logout');