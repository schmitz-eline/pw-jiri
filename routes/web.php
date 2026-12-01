<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.onboarding')->name('onboarding');

Route::middleware('auth')->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');

    Route::livewire('/exams', 'pages::exams.index')->name('exams.index');
    Route::livewire('/exams/create', 'pages::exams.create')->name('exams.create');
    Route::livewire('/exams/{exam}/edit', 'pages::exams.edit')->name('exams.edit');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::view('/settings', 'settings')->name('settings');
});
