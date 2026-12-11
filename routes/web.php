<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

// ---------- CUSTOMER (QR scan se aate hain: /t/{token}) ----------
Route::prefix('t/{token}')->name('customer.')->group(function () {
    Route::get('/', [CustomerController::class, 'menu'])->name('menu');
    Route::post('/order', [CustomerController::class, 'placeOrder'])->name('order');
    Route::get('/status', [CustomerController::class, 'status'])->name('status');
    Route::post('/feedback', [CustomerController::class, 'feedback'])->name('feedback');
    Route::get('/pay', [CustomerController::class, 'pay'])->name('pay');
    Route::post('/pay', [CustomerController::class, 'processPayment'])->name('pay.process');
});

// ---------- ADMIN ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->name('login.post');

    Route::middleware(AdminAuth::class)->group(function () {
        Route::post('logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('items/{item}/status', [AdminController::class, 'updateItem'])->name('items.status');
        Route::post('orders/{order}/paid', [AdminController::class, 'markPaid'])->name('orders.paid');

        Route::get('menu', [AdminController::class, 'menu'])->name('menu');
        Route::post('menu', [AdminController::class, 'menuStore'])->name('menu.store');
        Route::post('menu/{item}/toggle', [AdminController::class, 'menuToggle'])->name('menu.toggle');
        Route::delete('menu/{item}', [AdminController::class, 'menuDestroy'])->name('menu.destroy');

        Route::get('tables', [AdminController::class, 'tables'])->name('tables');
        Route::post('tables', [AdminController::class, 'tablesStore'])->name('tables.store');
        Route::delete('tables/{table}', [AdminController::class, 'tablesDestroy'])->name('tables.destroy');

        Route::get('feedback', [AdminController::class, 'feedback'])->name('feedback');
    });
});
