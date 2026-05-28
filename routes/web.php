<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\MenuItemController;

// Route halaman utama (customer)
Route::get('/', [FrontendController::class, 'index']);

// Route untuk menerima data pesanan dari keranjang belanja (JavaScript)
Route::post('/checkout', [FrontendController::class, 'checkout'])->name('checkout');

// Route Admin Panel (CRUD Menu)
Route::resource('admin/menu', MenuItemController::class)->names('admin.menu');