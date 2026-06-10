<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [ShopController::class, 'index'])->name('shop.index');

Route::post('/cart/add', [ShopController::class, 'addToCart'])
    ->name('cart.add');

Route::delete(
    '/cart/remove/{id}',
    [ShopController::class, 'removeCart']
)
    ->name('cart.remove');

Route::get('/cart', [ShopController::class, 'cart'])
    ->name('cart.index');

Route::resource('products', ProductController::class);

Route::get('/checkout', [ShopController::class, 'checkout'])
    ->name('checkout');

Route::post('/checkout', [ShopController::class, 'placeOrder'])
    ->name('checkout.store');

Route::get(
    '/order-success/{order}',
    [ShopController::class, 'success']
)->name('order.success');
