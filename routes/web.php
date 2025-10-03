<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home Page (Main Landing Page)
Route::get('/home', [ProductController::class, 'index'])->name('home');

// Products Page
Route::get('/products', [ProductController::class, 'products'])->name('products');

// Testimonials Page
Route::get('/testimonials', [ProductController::class, 'testimonials'])->name('testimonials');

// Contact Us Page
Route::get('/contact', [ProductController::class, 'contact'])->name('contact');

// You can delete the default Route::get('/', ...) if it exists.
