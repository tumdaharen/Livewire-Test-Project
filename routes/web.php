<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::view('employee','employee')->name('employee');

    Route::view('company','company')->name('company');

    Route::view('client','client')->name('client');
});

require __DIR__.'/settings.php';
