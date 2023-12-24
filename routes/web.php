<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/onboarding', function () {
        return view('onboarding'); // This view would include @livewire('onboarding-chat')
    })->name('onboarding');
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
