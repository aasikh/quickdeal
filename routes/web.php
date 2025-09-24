<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('products', [ProductController::class, 'index'])->name('products.index');

Route::middleware(['auth', 'isAdmin'])->group(function () {
   Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
   Route::post('products', [ProductController::class, 'store'])->name('products.store');
   Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
   Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
   Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// This must be **after** the above
Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');


// Route::middleware(['auth', 'isAdmin'])->group(function (){
//    Route::resource('products', ProductController::class);
// });

Route::get('cart/', [CartController::class, 'index'])->name('cart.index');
Route::post('cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::put('cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

Route::get('checkout/', [OrderController::class, 'create'])->name('checkout.create');
Route::post('checkout/', [OrderController::class, 'store'])->name('checkout.store');
Route::get('orders/', [OrderItemController::class, 'index'])->name('order.index');
Route::post('orders/', [OrderItemController::class, 'store'])->name('order.store');
Route::post('payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

Route::get('order-success/{id}', [OrderController::class, 'success'])->name('checkout.order-success');


require __DIR__.'/auth.php';
