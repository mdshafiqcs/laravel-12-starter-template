<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {

    if (Auth::check()) {
        return redirect('/dashboard');
    }

    return view('auth.login');

})->name('login');

Route::post('/login', [AuthController::class, 'loginUser'])->name('login.submit');

// Route::get('/register', [AuthController::class, 'registerPage'])->name('register');

Route::post('/register', [AuthController::class, 'registerUser'])->name('register.submit');

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profilePage'])->name('profile');
    Route::post('/profile/update-information', [AuthController::class, 'updateProfileInformation'])->name('profile.update-information');
    Route::post('/profile/update-password', [AuthController::class, 'updateProfilePassword'])->name('profile.update-password');


});



// ==================================== 

/// error fallback route

Route::fallback(function () {
    return view('errors.404');
});