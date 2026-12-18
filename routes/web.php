
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Main page - only accessible after login
Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/dashboard', function () {
    return view('home');
<<<<<<< HEAD
})->name('home');

Route::get('/product', function () {
    return view('product');
})->name('product');
=======
})->middleware('auth')->name('home');
>>>>>>> origin/main

// Public pages
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

<<<<<<< HEAD
// CHECKOUT PAGE
Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');
=======
// Login page
Route::get('/login', function () {
    return view('login');
})->middleware('guest')->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.store');

// Registration page
Route::get('/signup', function () {
    return view('signup');
})->middleware('guest')->name('signup');

Route::post('/signup', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('signup.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
>>>>>>> origin/main
