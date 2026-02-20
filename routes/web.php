<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop page
Route::get('/shop', [ShopController::class, 'index'])->name('shop');

// Wishlist page
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');

// Cart page
Route::get('/cart', [CartController::class, 'index'])->name('cart');

// Contact page
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');

// About page
Route::get('/about-us', [AboutController::class, 'index'])->name('about');

// User profile page (protected)
Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

// Breeze auth routes
require __DIR__.'/auth.php';

// Example product routes
Route::get('/products', function () {
    return 'All Products Page';
})->name('products.all');

Route::get('/products/category/{id}', function ($id) {
    return "Category: $id";
})->name('products.category');
