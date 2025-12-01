<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;





Route::get('/', function () {
    return view('website.home');
})->name('home');

Route::get('/about', function () {
    return view('website.about');
})->name('about');

Route::get('/products', function () {
    return view('website.products');
})->name('products');

Route::get('/processing', function () {
    return view('website.processing');
})->name('processing');

Route::get('/gallery', function () {
    return view('website.gallery');
})->name('gallery');

Route::get('/contact', function () {
    return view('website.contact');
})->name('contact');



// Route Login/Logout
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AdminAuthController::class, 'login']);

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Route Dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth'])->name('admin.dashboard');

// Route redirect
Route::get('/dashboard', function () {
    return redirect('/admin/dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
