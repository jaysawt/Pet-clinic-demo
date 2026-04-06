<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('welcome');
// })->name('home');

// Route::middleware(['auth'])->group(function () {
//     Route::get('dashboard', function () {
//         return Inertia::render('dashboard');
//     })->name('dashboard');
// });

// Done so that the route goes to build files from react to serve the frontend, and api routes are handled by api.php
Route::get('/', function () {
    return File::get(public_path('index.html'));
})->where('any', '^(?!react|assets|images|logo|css|js|api).*$');

// require __DIR__.'/settings.php';
// require __DIR__.'/auth.php';
