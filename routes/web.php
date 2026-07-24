<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/auth.php';

Route::get('/', function () {
    return view('member.welcome');
});

Route::get('/dashboard', function () {
    return view('member.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//EDITING PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//GOOGLE OAUTH
Route::get('/auth/google/redirect', [LoginController::class, 'redirectToProvider'])
    ->name('google.login');

Route::get('/auth/google/callback', [LoginController::class, 'handleProviderCallback'])
    ->name('google.callback');
