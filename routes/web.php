
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Main page
Route::get('/', function () {
    return redirect()->route('home');
});

// Dashboard - accessible only after login
Route::get('/dashboard', function () {
    return view('home');
})->middleware('auth')->name('home');

// Product Page - Public
Route::get('/product', function () {
    return view('product');
})->name('product');

// About Page - Public
Route::get('/about', function () {
    return view('about');
})->name('about');

// Contact Page - Public
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Checkout / Cart - Public
Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

// Login Page
Route::get('/login', function () {

    // Redirect the user to checkout after successful login
    if (request()->query('redirect') === 'checkout') {
        session()->put('url.intended', route('checkout'));
    }

    return view('login');

})->middleware('guest')->name('login');

// Login Submission
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.store');

// Sign Up Page
Route::get('/signup', function () {
    return view('signup');
})->middleware('guest')->name('signup');

// Registration Submission
Route::post('/signup', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('signup.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
