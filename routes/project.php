<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KitchenController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\ReservationAdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/keranjang', [CartController::class, 'show'])->name('cart');
    Route::post('/keranjang/{item}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/pesanan', [CustomerController::class, 'orders'])->name('orders.index');
    Route::get('/pesanan/{order:code}', [CustomerController::class, 'order'])->name('orders.show');
    Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservasi/baru', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/reservasi/{reservation:code}/batal', [ReservationController::class, 'cancel'])->name('reservations.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('menu', MenuItemController::class)->parameters(['menu' => 'item'])->except('show');
    Route::patch('menu/{item}/toggle', [MenuItemController::class, 'toggle'])->name('menu.toggle');
    Route::get('reservations', [ReservationAdminController::class, 'index'])->name('reservations.index');
    Route::patch('reservations/{reservation}', [ReservationAdminController::class, 'update'])->name('reservations.update');
    Route::get('kitchen', [KitchenController::class, 'index'])->name('kitchen');
    Route::patch('kitchen/{order}', [KitchenController::class, 'advance'])->name('kitchen.advance');
});
