<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.onboarding')->name('onboarding');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/exams', 'exams.index')->name('exams');
    Route::view('/projects', 'projects.index')->name('projects');
    Route::view('/contacts', 'contacts.index')->name('contacts');
    Route::view('/settings', 'settings')->name('settings');
});
