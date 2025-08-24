<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;

Route::view('/', 'welcome')->name('welcome');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/services', 'services')->name('services');


Route::get('/home_page',
[MainController::class, 'homepage'])->name('homepage');
Route::get('/contact_page',
[MainController::class, 'contactpage'])->name('contactpage');
Route::get('/services_page',
[MainController::class, 'servicespage'])->name('servicespage');

Route::get(
    '/product_for',
    [ProductController::class,'product_form']
)->name('product_form');

Route ::post(
    '/inka',
    [ProductController::class,'store_product']
)->name('reister');

Route ::get(
    '/all_products',
    [ProductController::class,'all_products'])->name('all_products');

Route ::get(
    '/delete_product/{product_id}',
    [ProductController::class,'delete_product'])->name('delete_product');

    Route ::get(
        '/edit_product/{id}',
        [ProductController::class,'edit_product']
    )->name('edit_product');

    Route ::post(
        '/update_product/{id}',
        [ProductController::class,'update_product']
    )->name('update_product');

     Route ::post(
        '/sell_product/{id}',
        [ProductController::class,'sell_product']
    )->name('sell_product');


     Route ::post(
        '/purchase_product/{id}',
        [ProductController::class,'purchase_product']
    )->name('purchase_product');

    Route ::get('/registration_form',
    [UserController::class, 'registration_form'])
    ->name('registration_form');

 Route ::post('/store_user',
 [UserController::class, 'store_user'])
 ->name('store_user');
