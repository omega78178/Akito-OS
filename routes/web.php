<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');
    Route::view('school', 'school.school')->name('school');
    Route::view('piano', 'piano.piano')->name('piano');
    Route::view('fitness', 'fitness.fitness')->name('fitness');
    Route::view('development', 'development.development')->name('development');
    Route::view('finance', 'finance.finance')->name('finance');
    Route::view('productivity', 'productivity.productivity')->name('productivity');
});

require __DIR__.'/settings.php';
