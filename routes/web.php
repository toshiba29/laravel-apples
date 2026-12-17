<?php

use App\Http\Controllers\AppleController;
use Illuminate\Support\Facades\Route;

Route::get('apple', [AppleController::class, 'index'])
    ->name('apples.index');

Route::get('apple/create', [AppleController::class, 'create'])
    ->name('apples.create');

Route::post('apple/eat', [AppleController::class, 'eat'])
    ->name('apples.eat');
    
Route::post('apple/pick', [AppleController::class, 'pick'])
    ->name('apples.pick');
    
Route::get('apple/fall', [AppleController::class, 'fall'])
    ->name('apples.fall');
    
Route::get('apple/delete', [AppleController::class, 'delete'])
    ->name('apples.delete');

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
