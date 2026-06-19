<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// routes/web.php

Route::livewire('/categories', 'pages::category.index')
    ->middleware(['auth'])
    ->name('category.index');

require __DIR__.'/settings.php';
