<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MerchantOrderController;
use App\Http\Controllers\MerchantProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return Auth::user()->role === 'merchant'
        ? redirect()->route('merchant.orders.index')
        : redirect()->route('customer.marketplace');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/invoice/{order:invoice_number}', [InvoiceController::class, 'show'])->name('invoice.show');

    Route::middleware('role:merchant')->prefix('merchant')->name('merchant.')->group(function () {
        Route::get('/dashboard', [MerchantOrderController::class, 'index'])->name('dashboard');
        Route::get('/profile', [MerchantProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [MerchantProfileController::class, 'update'])->name('profile.update');
        
        Route::resource('menus', MenuController::class)->except(['show']);
        
        Route::get('/orders', [MerchantOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [MerchantOrderController::class, 'updateStatus'])->name('orders.status');
    });

    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create/{menu}', [CustomerOrderController::class, 'create'])->name('orders.create');
        Route::post('/orders/store/{menu}', [CustomerOrderController::class, 'store'])->name('orders.store');
    });
});
require __DIR__.'/settings.php';
