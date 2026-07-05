<?php

use App\Http\Controllers\API\Admin\ProductController;
use App\Http\Controllers\API\Auth\LoginController;
use App\Http\Controllers\API\Auth\RegisterController;
use App\Http\Controllers\API\Customer\CartController;
use App\Http\Controllers\API\Customer\CategoryController;
use App\Http\Controllers\API\Customer\PaymentController;
use App\Http\Controllers\API\Customer\ProductController as CustomerProductController;
use App\Http\Controllers\API\Customer\ShippingAddressController;
use Illuminate\Support\Facades\Route;

Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login');
Route::post('/login', [LoginController::class, 'customerLogin'])->name('login');
Route::post('/register', [RegisterController::class, 'index'])->name('register');

Route::middleware(['jwt.cookie','role:admin'])->prefix('admin')->group(function () {
    Route::get('/product', [ProductController::class, 'getAllProduct']);
    Route::get('/product/search', [ProductController::class, 'search']);
    Route::get('/product/{id}', [ProductController::class, 'getSingleProduct']);
    Route::get('/product-with-category', [ProductController::class, 'getAllProductwithCategory']);
    Route::post('/product', [ProductController::class, 'createProduct']);
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::post('/refresh',[LoginController::class, 'refresh']);
});

// without auth for customer
Route::prefix('products')->group(function () {
    Route::get('/', [CustomerProductController::class, 'getAllProductwithCategory']);
    Route::get('/search', [CustomerProductController::class, 'search']);
    Route::get('/categories', [CategoryController::class, 'getAllCategories']);
    Route::get('/{id}', [CustomerProductController::class, 'getSingleProduct']);
});

Route::middleware(['jwt.cookie','role:customer'])->group(function () {

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'getCart']);
        Route::get('/checkout', [CartController::class, 'checkout']);
        Route::post('/', [CartController::class, 'addToCart']);
        Route::put('/{id}', [CartController::class, 'updateCart']);
        Route::delete('/{id}', [CartController::class, 'removeCart']);
    });

    Route::prefix('shipping-addresses')->group(function () {
        Route::get('/', [ShippingAddressController::class, 'index']);
        Route::post('/', [ShippingAddressController::class, 'store']);
        Route::delete('/{id}', [ShippingAddressController::class, 'destroy']);
    });

    Route::prefix('customer')->group(function () {
        Route::get('/', [LoginController::class, 'userInfo']);
    });

    Route::post('/payment',[PaymentController::class,'makePayment']);
    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment']);

    Route::post('/logout', [LoginController::class, 'logout']);
    Route::post('/refresh',[LoginController::class, 'refresh']);
});

