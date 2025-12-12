<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Models\Product;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| ROUTE UTAMA (UMUM)
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', fn() => view('index'));

// Auth Page (Login/Register UI)
Route::get('/auth', fn() => view('auth'));

// About Page
Route::get('/about', fn() => view('about'))->name('about');

// Contact Page
Route::get('/contact', fn() => view('contact'))->name('contact');

// Menu Page (papar produk dari DB)
Route::get('/menu', function () {
    $products = Product::latest()->get();
    return view('menu', compact('products'));
})->name('menu');



/*
|--------------------------------------------------------------------------
| ROUTE CUSTOMER (Perlu Login & Role Customer)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {

    // Dashboard Customer
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/update', [DashboardController::class, 'update'])->name('dashboard.update');

    // Cart
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'viewCart'])->name('cart');
    Route::delete('/cart/remove/{id}', [CartController::class, 'removeItem'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');

    // Checkout
    Route::get('/checkout', [OrderController::class, 'showCheckoutPage'])->name('checkout.view');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.process');

    // Orders (Customer)
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('orders');
});



/*
|--------------------------------------------------------------------------
| ROUTE ADMIN (Perlu Login & Role Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Admin Redirect
    Route::get('/admin', fn() => redirect()->route('admin.products'))->name('admin.dashboard');

    // Produk CRUD
    Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::post('/admin/products/{id}/update', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // ✅ Pesanan Pelanggan (Admin)
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::post('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
});



/*
|--------------------------------------------------------------------------
| ROUTE RIDER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:rider'])->group(function () {
    Route::get('/rider', [OrderController::class, 'riderOrders'])->name('rider.dashboard');
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});



/*
|--------------------------------------------------------------------------
| ROUTE AUTHENTICATION (REGISTER, LOGIN, LOGOUT)
|--------------------------------------------------------------------------
*/
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');



/*
|--------------------------------------------------------------------------
| ROUTE LUPA PASSWORD
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'verifyEmail'])->name('password.verify');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/menu'); // lepas verify terus ke menu
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Link pengesahan telah dihantar semula!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


// TOYYIBPAY PAYMENT
// Route::get('/payment/create', [App\Http\Controllers\PaymentController::class, 'createBill'])->name('payment.create');
// Route::get('/payment/return', [App\Http\Controllers\PaymentController::class, 'paymentReturn'])->name('payment.return');
// Route::post('/payment/callback', [App\Http\Controllers\PaymentController::class, 'paymentCallback'])->name('payment.callback');

Route::middleware(['auth'])->group(function () {
    Route::post('/checkout/payment', [PaymentController::class, 'createBill'])->name('payment.createBill');
    Route::get('/payment/return', [PaymentController::class, 'paymentReturn'])->name('checkout.sucess');
    Route::post('/payment/callback', [PaymentController::class, 'paymentCallback'])->name('payment.callback');
});
// payment.return