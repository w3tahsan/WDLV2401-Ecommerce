<?php

use App\Http\Controllers\BackendController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderConroller;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StripePaymentController;
use Illuminate\Support\Facades\Route;

// frontend
Route::get('/', [FrontendController::class, 'welcome']);
Route::get('/user', [FrontendController::class, 'user']);

// backend
Route::get('/dashboard', [BackendController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//Users
Route::get('/edit/profile', [UserController::class, 'edit_profile'])->name('edit.profile');
Route::post('/update/profile', [UserController::class, 'update_profile'])->name('update.profile');
Route::post('/update/password', [UserController::class, 'update_password'])->name('update.password');
Route::post('/update/photo', [UserController::class, 'update_photo'])->name('update.photo');


//To do
Route::get('/to/do', [ToDoController::class, 'todo'])->name('to.do');
Route::post('/to/do/store', [ToDoController::class, 'todo_store'])->name('todo.store');
Route::get('/to/do/delete/{user_id}', [ToDoController::class, 'todo_delete'])->name('todo.delete');
Route::get('/my/task', [ToDoController::class, 'my_task'])->name('my.task');
Route::post('/my/task/done', [ToDoController::class, 'my_task_done'])->name('status.done');

//Category
Route::get('/add/category', [CategoryController::class, 'add_category'])->name('add.category');
Route::post('/store/category', [CategoryController::class, 'store_category'])->name('store.category');
Route::get('/edit/category/{id}', [CategoryController::class, 'edit_category'])->name('edit.category');
Route::post('/update/category/{id}', [CategoryController::class, 'update_category'])->name('update.category');
Route::get('/delete/category/{id}', [CategoryController::class, 'delete_category'])->name('delete.category');
Route::get('/trash/category', [CategoryController::class, 'trash_category'])->name('trash.category');
Route::get('/restore/category/{id}', [CategoryController::class, 'restore_category'])->name('restore.category');
Route::get('/pdelete/category/{id}', [CategoryController::class, 'pdelete_category'])->name('pdelete.category');
Route::post('/store/subcategory', [CategoryController::class, 'store_subcategory'])->name('store.subcategory');
Route::get('/edit/subcategory/{id}', [CategoryController::class, 'edit_subcategory'])->name('edit.subcategory');
Route::post('/update/subcategory/{id}', [CategoryController::class, 'update_subcategory'])->name('update.subcategory');

// TAG
Route::get('/tag', [TagController::class, 'tag'])->name('tag');
Route::post('/tag/store', [TagController::class, 'tag_store'])->name('tag.store');

//Product
Route::get('/add/product', [ProductController::class, 'add_product'])->name('add.product');
Route::post('/product/store', [ProductController::class, 'store_product'])->name('store.product');
Route::post('/getSubcategory', [ProductController::class, 'getSubcategory']);
Route::get('/product/list', [ProductController::class, 'product_list'])->name('product.list');
Route::get('/product/delete/{id}', [ProductController::class, 'product_delete'])->name('product.delete');
Route::get('/variation', [ProductController::class, 'variation'])->name('product.variation');
Route::post('/color/store', [ProductController::class, 'color_store'])->name('color.store');
Route::post('/size/store', [ProductController::class, 'size_store'])->name('size.store');
Route::get('/inventory/{id}', [ProductController::class, 'inventory'])->name('inventory');
Route::post('/inventory/store/{id}', [ProductController::class, 'inventory_store'])->name('inventory.store');

//Coupon
Route::get('/coupon', [CouponController::class, 'coupon'])->name('coupon');
Route::post('/coupon/store', [CouponController::class, 'coupon_store'])->name('coupon.store');

//Order
Route::get('orders', [OrderConroller::class, 'orders'])->name('orders');
Route::post('order/status/{id}', [OrderConroller::class, 'order_status'])->name('order.status');
Route::get('invoice/downlaod/{order_id}', [OrderConroller::class, 'downlaod_invoice'])->name('download.invoice');


Route::controller(StripePaymentController::class)->group(function () {
    Route::get('stripe', 'stripe');
    Route::post('stripe/{order_id}', 'stripePost')->name('stripe.post');
});
