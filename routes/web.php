<?php

use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.onboarding')->name('onboarding');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
    Route::view('/projects', 'projects.index')->name('projects.index');
    Route::view('/contacts', 'contacts.index')->name('contacts.index');
    Route::view('/settings', 'settings')->name('settings');
});
