<?php

use App\Http\Controllers\ContactPhotoController;
use App\Http\Controllers\ResourceDownloadController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.onboarding')->name('onboarding');

Route::middleware('auth')->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');

    Route::livewire('/exams', 'pages::exams.index')->name('exams.index');
    Route::livewire('/exams/create', 'pages::exams.create')->name('exams.create');
    Route::livewire('/exams/{exam}/edit', 'pages::exams.edit')->name('exams.edit');

    Route::livewire('/projects', 'pages::projects.index')->name('projects.index');
    Route::livewire('/projects/create', 'pages::projects.create')->name('projects.create');
    Route::livewire('/projects/{project}/edit', 'pages::projects.edit')->name('projects.edit');

    Route::livewire('/contacts', 'pages::contacts.index')->name('contacts.index');
    Route::livewire('/contacts/create', 'pages::contacts.create')->name('contacts.create');
    Route::livewire('/contacts/{contact}/edit', 'pages::contacts.edit')->name('contacts.edit');

    Route::livewire('/exams/{exam}/students/{participation}/evaluation', 'pages::evaluation.edit')->name('evaluation.edit');

    Route::view('/settings', 'settings')->name('settings');

    Route::get('/resources/{resource}/download', ResourceDownloadController::class)->name('resources.download');
    Route::get('/contacts/{contact}/photo/{width?}', ContactPhotoController::class)->whereNumber('width')->name('contacts.photo');
});
