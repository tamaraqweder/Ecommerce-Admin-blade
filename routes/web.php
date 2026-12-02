<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SellerController;

use App\Http\Controllers\CatigoreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\OrderitemController;
use App\Http\Controllers\DashboardController;

Route::get('usershow',[UserController::class,'index'])->name('user.index');
Route::get('usercreate',[UserController::class,'create'])->name('user.create');
Route::post('userstore',[UserController::class,'store'])->name('user.store');
Route::get('useredit/{id}',[UserController::class,'edit'])->name('user.edit');
Route::put('userupdate/{id}',[UserController::class,'update'])->name('user.update');
Route::delete('userdelete/{id}',[UserController::class,'destroy'])->name('user.delete');


Route::get('sellershow',[SellerController::class,'index'])->name('seller.index');
Route::get('sellercreate',[SellerController::class,'create'])->name('seller.create');
Route::post('sellerstore',[SellerController::class,'store'])->name('seller.store');
Route::get('sellerdeit/{id}',[SellerController::class,'edit'])->name('seller.edit');
Route::put('sellerupdate/{id}', [SellerController::class, 'update'])->name('seller.update');
Route::delete('sellerdelete/{id}', [SellerController::class, 'destroy'])->name('seller.delete');


Route::get('catshow',[CatigoreController::class,'index'])->name('cat.index');
Route::get('catcreate',[CatigoreController::class,'create'])->name('cat.create');
Route::post('catstore',[CatigoreController::class,'store'])->name('cat.store');
Route::get('catedit/{id}', [CatigoreController::class, 'edit'])->name('cat.edit');
Route::put('catupdate/{id}', [CatigoreController::class, 'update'])->name('cat.update');
Route::delete('catdelete/{id}', [CatigoreController::class, 'destroy'])->name('cat.delete');


Route::get('productshow',[ProductController::class,'index'])->name('product.index');
Route::get('productcreate',[ProductController::class,'create'])->name('product.create');
Route::post('productstore',[ProductController::class,'store'])->name('product.store');
Route::get('productedit/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::put('productupdate/{id}', [ProductController::class, 'update'])->name('product.update');
Route::delete('productdelete/{id}', [ProductController::class, 'destroy'])->name('product.delete');


Route::get('ordershow', [OrderController::class, 'index']) ->name('order.index');
Route::get('ordercreate', [OrderController::class, 'create'])->name('order.create');
Route::post('orderstore', [OrderController::class, 'store'])
    ->name('order.store');
    Route::get('orderedit/{id}', [OrderController::class, 'edit'])
    ->name('order.edit');

Route::put('orderupdate/{id}', [OrderController::class, 'update'])
    ->name('order.update');

    Route::delete('orderdelete/{id}', [OrderController::class, 'destroy'])
    ->name('order.delete');



    Route::get('orderitemshow', [OrderitemController::class, 'index'])
    ->name('orderitem.index');

    Route::get('orderitemcreate', [OrderitemController::class, 'create'])
    ->name('orderitem.create');
    Route::post('orderitemstore', [OrderitemController::class, 'store'])
    ->name('orderitem.store');
    Route::get('orderitemedit/{id}', [OrderitemController::class, 'edit'])
    ->name('orderitem.edit');

Route::put('orderitemupdate/{id}', [OrderitemController::class, 'update'])
    ->name('orderitem.update');
    Route::delete('orderitemdelete/{id}', [OrderitemController::class, 'destroy'])
    ->name('orderitem.delete');


    //show
    Route::get('orderdetails/{id}', [OrderController::class, 'show'])
    ->name('order.show');

    Route::get('userdetails/{id}', [UserController::class, 'show'])
    ->name('user.show');

    Route::get('sellerdetails/{id}', [SellerController::class, 'show'])
    ->name('seller.show');

    Route::get('catigoredetails/{id}', [CatigoreController::class, 'show'])
    ->name('catigore.show');

    Route::get('productdetails/{id}', [ProductController::class, 'show'])
    ->name('product.show');


    Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');