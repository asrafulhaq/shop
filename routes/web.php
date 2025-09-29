<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;


Route::get('/shop/' , [ FrontendController::class, 'showShopPage' ]);
Route::get('/shop/{slug}' , [ FrontendController::class, 'showSingleProduct' ]);
Route::get('/category/{slug}' , [ FrontendController::class, 'showShopPage' ]) -> name('category.product');
Route::get('/brand/{slug}' , [ FrontendController::class, 'showShopPage' ]) -> name('brand.product');
Route::get('/tag/{slug}' , [ FrontendController::class, 'showShopPage' ]) -> name('tag.product');



Route::resource('/brand', BrandController::class);
Route::resource('/tag', TagController::class);
Route::resource('/category', CategoryController::class);
Route::resource('/product', ProductController::class);
Route::resource('/gallery', GalleryController::class);