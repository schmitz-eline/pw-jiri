<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.onboarding')->name('onboarding');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::view('/settings', 'settings')->name('settings');
});
