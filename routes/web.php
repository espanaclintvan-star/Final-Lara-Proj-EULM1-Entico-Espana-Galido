
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Main page
Route::get('/', function () {
    return redirect()->route('home');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('home');
})->middleware('auth')->name('home');

// Product Page
Route::get('/product', function () {
    return view('product');
})->name('product');

// About Page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Contact Page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Checkout Page
Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

// Login page
Route::get('/login', function () {
    return view('login');
})->middleware('guest')->name('login');

// Login submission
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.store');

// Registration page
Route::get('/signup', function () {
    return view('signup');
})->middleware('guest')->name('signup');

// Registration submission
Route::post('/signup', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('signup.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
