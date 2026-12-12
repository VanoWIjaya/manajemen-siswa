<?php

use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $students = Student::latest()->get();
    return view('students.index', compact('students'));
});

Route::resource('students', StudentController::class);
