<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// HOME - PUBLIC
Route::get('/', function () {
    return view('home');
})->name('home');

// PRODUCT - PUBLIC
Route::get('/product', function () {
    return view('product');
})->name('product');

// ABOUT - PUBLIC
Route::get('/about', function () {
    return view('about');
})->name('about');

// CONTACT - PUBLIC
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// CHECKOUT / CART - PUBLIC
Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

// LOGIN
Route::get('/login', function () {
    if (request()->query('redirect') === 'checkout') {
        session()->put('url.intended', route('checkout'));
    }

    return view('login');
})->middleware('guest')->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.store');

// SIGN UP
Route::get('/signup', function () {
    return view('signup');
})->middleware('guest')->name('signup');

Route::post('/signup', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('signup.store');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');