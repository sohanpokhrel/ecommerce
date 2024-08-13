<?php

use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth:admin', 'admin_role')->name('admin.')->prefix('admin')->group(function () {
    Route::resource('/company', CompanyController::class)->names('company');
    Route::resource('/carousel', CarouselController::class)->names('carousel');
});

Route::middleware('auth:admin')->name('admin.')->prefix('admin')->group(function () {
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin_auth.php';
