<?php

use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('customer/info', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('customer/register', [CustomerController::class, 'register']);
Route::post('customer/login', [CustomerController::class, 'login']);
Route::post('customer/logout', [CustomerController::class, 'logout']);
Route::post('customer/update/{id}', [CustomerController::class, 'customer_update']);
Route::post('forgot/password', [CustomerController::class, 'forgot_password']);
Route::post('password/reset', [CustomerController::class, 'password_reset']);


//Category
Route::get('all/category', [CategoryController::class, 'all_category']);

//Product
Route::get('new/product', [ProductController::class, 'new_products']);
Route::get('all/product', [ProductController::class, 'all_products']);
Route::get('product/details/{id}', [ProductController::class, 'product_details']);
Route::get('colors', [ProductController::class, 'colors']);

//Cart 
Route::post('add/cart', [CartController::class, 'add_cart']);
Route::get('cart/{id}', [CartController::class, 'cart']);
Route::post('cart/update', [CartController::class, 'cart_update']);

//Coupon
Route::post('coupon/apply', [CheckoutController::class, 'coupon_apply']);
Route::post('checkout', [CheckoutController::class, 'checkout']);

//order
Route::get('myorder/{id}', [OrderController::class, 'my_order']);
Route::get('invoice/downlaod/{order_id}', [OrderController::class, 'downlaod_invoice']);


//search
Route::post('/search', [SearchController::class, 'search']);