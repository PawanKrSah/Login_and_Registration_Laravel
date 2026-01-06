<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Added for the logout fix
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PasswordResetController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. Guest Routes (Login, Register, Password Reset) ---

// Login
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Register
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Forgot Password
Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');


// --- 2. Protected Routes (Logged-in Users Only) ---

// Dashboard (Home Page)
Route::get('/', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Logout
Route::get('/logout', function () {
    Auth::logout(); // Uses the Facade to avoid errors

    // Security cleanup
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->middleware('auth');
