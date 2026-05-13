<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;


Route::get('/', [UserController::class, 'home'])->name('index');


Route::get('/product_details/{id}', [UserController::class, 'productDetails'])->name('product_details');
Route::get('/allproducts', [UserController::class, 'allproducts'])->name('viewallproducts');


Route::get('/dashboard', [UserController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/shop', [UserController::class, 'Shop'])->middleware(['auth', 'verified'])->name('shop');
Route::get('/why', [UserController::class, 'Why'])->middleware(['auth', 'verified'])->name('why');
Route::get('/testimonial', [UserController::class, 'Testimonial'])->middleware(['auth', 'verified'])->name('testimonial');
Route::get('/contact', [UserController::class, 'Contact'])->middleware(['auth', 'verified'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::post('/search-product', [UserController::class, 'searchProduct'])->name('user.search');
Route::post('/contact', [UserController::class, 'contact'])->name('contact.store');

Route::get('/addtocart/{id}', [UserController::class, 'addToCart'])->middleware(['auth', 'verified'])->name('add_to_cart');
Route::get('/cartproducts', [UserController::class, 'cartProducts'])->middleware(['auth', 'verified'])->name('cartproducts');
Route::get('/removecartproduct/{id}', [UserController::class, 'removecartProduct'])->middleware(['auth', 'verified'])->name('removecartproduct');
Route::post('/confirm_order', [UserController::class, 'confirmorder'])->middleware(['auth', 'verified'])->name('confirm_order');

Route::get('/myorders', [UserController::class, 'myOrders'])->middleware(['auth', 'verified'])->name('myorders');

Route::post('/mpesa/stkpush', [MpesaController::class, 'stkPush'])->name('mpesa.stkpush');
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])->name('mpesa.callback');
Route::get('/mpesa/token', [MpesaController::class, 'getAccessToken']);


Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('admin')->group(function () {
    Route::get('/add_category', [AdminController::class, 'addcategory'])->name('admin.addcategory');
    Route::post('/add_category', [AdminController::class, 'postaddcategory'])->name('admin.postaddcategory');
    Route::get('/view_category', [AdminController::class, 'viewcategory'])->name('admin.viewcategory');
    Route::get('/delete_category/{id}', [AdminController::class, 'deletecategory'])->name('admin.categorydelete');
    Route::get('/update_category/{id}', [AdminController::class, 'updatecategory'])->name('admin.categoryupdate');
    Route::post('/update_category/{id}', [AdminController::class, 'postupdatecategory'])->name('admin.postupdatecategory');
    Route::get('/add_product', [AdminController::class, 'addproduct'])->name('admin.addproduct');
    Route::post('/add_product', [AdminController::class, 'postaddproduct'])->name('admin.postaddproduct');
    Route::get('/view_product', [AdminController::class, 'viewproduct'])->name('admin.viewproduct');
    Route::get('/deleteproduct/{id}', [AdminController::class, 'deleteproduct'])->name('admin.deleteproduct');
    Route::get('/updateproduct/{id}', [AdminController::class, 'updateproduct'])->name('admin.updateproduct');
    Route::post('/updateproduct/{id}', [AdminController::class, 'postupdateproduct'])->name('admin.postupdateproduct');
    Route::any('/search', [AdminController::class, 'searchproduct'])->name('admin.searchproduct');
    Route::get('/vieworder', [AdminController::class, 'viewOrder'])->name('admin.vieworder');
    Route::post('/change_status/{id}', [AdminController::class, 'changeStatus'])->name('admin.change_status');
    Route::any('/downloadpdf/{id}', [AdminController::class, 'downloadPDF'])->name('admin.downloadpdf');


});

require __DIR__ . '/auth.php';