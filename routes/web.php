<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.onboarding')->name('onboarding');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'app.dashboard')->name('dashboard');
});
