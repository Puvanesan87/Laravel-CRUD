<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\StudentController;

// Home route (optional)
Route::get('/', function () {
    return view('welcome');
});

// Teacher Routes
Route::resource('teachers', TeacherController::class);

// Subject Routes
Route::resource('subjects', SubjectController::class);

// Student Routes
Route::resource('students', StudentController::class);

