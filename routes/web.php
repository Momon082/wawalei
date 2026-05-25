<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::view('about', 'about')->name('about');

    Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');

    // Student management - All routes
    Route::get('students', [\App\Http\Controllers\studentmngtController::class, 'index'])->name('student.index');
    Route::get('students/create', [\App\Http\Controllers\studentmngtController::class, 'create'])->name('student.create');
    Route::post('students', [\App\Http\Controllers\studentmngtController::class, 'store'])->name('student.store');
    Route::get('students/{student}/edit', [\App\Http\Controllers\studentmngtController::class, 'edit'])->name('student.edit');
    Route::put('students/{student}', [\App\Http\Controllers\studentmngtController::class, 'update'])->name('student.update');
    Route::delete('students/{student}', [\App\Http\Controllers\studentmngtController::class, 'destroy'])->name('student.destroy');
});