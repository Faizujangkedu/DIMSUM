<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\MenuController as UserMenuController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [UserMenuController::class, 'index'])->name('user.dashboard');
    Route::get('/menus/search', [UserMenuController::class, 'search'])->name('menus.search');

    // Cart (frontend will POST JSON to /cart/add)
    Route::prefix('cart')->group(function () {
        Route::post('/add', [CartController::class, 'add'])->name('cart.add');        // expects body { id, name, price, image } or form
        Route::get('/summary', [CartController::class, 'summary'])->name('cart.summary');
        Route::get('/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    });

    // Order (simpan order dari user)
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');

    // Profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD Menu
        Route::get('/menus', [AdminMenuController::class, 'index'])->name('menus');
        Route::get('/menus/create', [AdminMenuController::class, 'create'])->name('menus.create');
        Route::post('/menus/store', [AdminMenuController::class, 'store'])->name('menus.store');
        Route::get('/menus/{id}/edit', [AdminMenuController::class, 'edit'])->name('menus.edit');
        Route::put('/menus/{id}/update', [AdminMenuController::class, 'update'])->name('menus.update');
        Route::delete('/menus/{id}/delete', [AdminMenuController::class, 'destroy'])->name('menus.destroy');

        // Orders Admin
        Route::get('/orders', [OrderAdminController::class, 'index'])->name('orders');            // admin.orders
        Route::get('/orders/{id}', [OrderAdminController::class, 'show'])->name('orders.show');  // admin.orders.show
        Route::put('/orders/{id}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.updateStatus');
    });

// auth routes (outside admin group)
require __DIR__ . '/auth.php';
