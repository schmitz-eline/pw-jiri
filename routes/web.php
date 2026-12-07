<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.onboarding')->name('onboarding');

Route::middleware('auth')->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');

    Route::livewire('/exams', 'pages::exams.index')->name('exams.index');
    Route::livewire('/exams/create', 'pages::exams.create')->name('exams.create');
    Route::livewire('/exams/{exam}/edit', 'pages::exams.edit')->name('exams.edit');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

    Route::livewire('/contacts', 'pages::contacts.index')->name('contacts.index');
    Route::livewire('/contacts/create', 'pages::contacts.create')->name('contacts.create');
    Route::livewire('/contacts/{contact}/edit', 'pages::contacts.edit')->name('contacts.edit');

    Route::view('/settings', 'settings')->name('settings');
});
