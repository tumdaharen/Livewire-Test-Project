<?php

use App\Livewire\Employee;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('employee', Employee::class )->name('employee');

    Route::view('company','company')->name('company');

    Route::view('client','client')->name('client');
});

require __DIR__.'/settings.php';
