<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Frontend\VendorRequestController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;




Route::get('/dashboard', [UserController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Frontend routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/search', [PageController::class, 'search'])->name('search');
Route::post('/vendor_request', [VendorRequestController::class, 'vendor_request'])->name('vendor_request');
Route::resource('/cart', CartController::class)->names('cart');
Route::resource('/address', AddressController::class)->names('address');
Route::resource('/order', OrderController::class)->names('order');




// Admin routes
Route::middleware('auth:admin', 'admin_role')->name('admin.')->prefix('admin')->group(function () {
    Route::resource('/company', CompanyController::class)->names('company');
    Route::resource('/carousel', CarouselController::class)->names('carousel');
});


// Vendor routes
Route::middleware('auth:admin')->name('admin.')->prefix('admin')->group(function () {
    Route::resource('/store', StoreController::class)->names('stores');
    Route::resource('/product', ProductController::class)->names('product');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin_auth.php';
