
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


// Home route
Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('courses.index');
    }

    return redirect()->route('login');

});


// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // Course search route
    Route::get(
        '/courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');


    // Student data route
    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');


    // Course resource routes
    Route::resource('courses', CourseController::class);


    // Student resource routes
    Route::resource('students', StudentController::class);

});
