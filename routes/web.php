<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::resource('students', StudentController::class);

Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
