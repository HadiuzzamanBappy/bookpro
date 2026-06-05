<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\SendMailController;

Route::get('/', [HomeController::class,'home']);
Route::get('shop', [HomeController::class,'shop']);
Route::get('contact_us', [HomeController::class,'contact_us']);
Route::get('why_us', [HomeController::class,'why_us']);
Route::get('testimonial', [HomeController::class,'testimonial']);

Route::post('contact/send_mail', [SendMailController::class,'send_mail'])
->name('send.contact');

Route::get('auth/google', [GoogleAuthController::class,'redirect'])->name('google-auth');
Route::get('auth/google/call-back', [GoogleAuthController::class,'callbackGoogle']);

Route::get('/dashboard', [HomeController::class,'login_home'])->
middleware(['auth', 'verified'])->name('dashboard');

Route::get('add_cart/{id}', [HomeController::class,'add_cart'])->
middleware(['auth', 'verified']);

Route::get('view_cart', [HomeController::class,'view_cart'])->
middleware(['auth', 'verified']);

Route::get('delete_product_cart/{id}', [HomeController::class,'delete_product_cart'])->
middleware(['auth', 'verified']);

Route::post('confirm_order', [HomeController::class,'confirm_order'])->
middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile_admin', [ProfileController::class, 'admin_edit'])->name('profile.admin_edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/dashboard', [HomeController::class,'admin_home'])->
middleware(['auth', 'admin']);

Route::get('product_details/{id}', [HomeController::class,'product_details']);

Route::get('view_category', [AdminController::class,'view_category'])->
middleware(['auth', 'admin']);

Route::post('add_category', [AdminController::class,'add_category'])->
middleware(['auth', 'admin']);

Route::get('update_category/{id}', [AdminController::class,'update_category'])->
middleware(['auth', 'admin']);

Route::get('delete_category/{id}', [AdminController::class,'delete_category'])->
middleware(['auth', 'admin']);

Route::get('add_product', [AdminController::class,'add_product'])->
middleware(['auth', 'admin']);

Route::post('upload_product', [AdminController::class,'upload_product'])->
middleware(['auth', 'admin']);

Route::get('view_product', [AdminController::class,'view_product'])->
middleware(['auth', 'admin']);

Route::get('delete_product/{id}', [AdminController::class,'delete_product'])->
middleware(['auth', 'admin']);

Route::get('edit_product/{id}', [AdminController::class,'edit_product'])->
middleware(['auth', 'admin']);

Route::post('update_product/{id}', [AdminController::class,'update_product'])->
middleware(['auth', 'admin']);

Route::get('search_product', [AdminController::class,'search_product'])->
middleware(['auth', 'admin']);

Route::get('view_order', [AdminController::class,'view_order'])->
middleware(['auth', 'admin']);

Route::get('update_order_status/{id}/{status}', [AdminController::class,'update_order_status'])->
middleware(['auth', 'admin']);
