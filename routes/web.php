<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
// Route::get('/', function () {
//     return view('welcome');
// });
Route::controller(AuthController::class)->group(function(){
    Route::get('/register' , 'Register')->name('register');
    Route::get('/login' , 'Login')->name('login');
    Route::get('/dashboard' , 'Dashboard')->name('dashboard')->middleware('auth');
    Route::post('/registerUser' , 'RegisterUser')->name('register.user');
    Route::post('/loginUser' , 'LoginUser')->name('login.user');
    // Route::get('/' , 'Interface')->name('interface')->middleware('auth.custom');
});
// Dashboard controller group 
Route::controller (DashboardController::class)->group(function(){
    Route::get('/logout' , 'logout')->name('logout');
    Route::get('dashboard' , 'dashboard')->name('dashboard');
});
// Product controller group 
Route::controller(ProductController::class)->group(function(){
    Route::get('/productList' , 'productlist')->name('productlist');
    Route::get('/formInsert' , 'formInsert_product')->name('formInsert_product');
    Route::post('/addproduct' , 'product_submit')->name('addproduct');
    Route::delete('/delete/{id}' , 'destroy')->name('delete');
});

Route::controller(CategoryController::class)->group(function(){
    Route::get('/category' , 'index')->name('category');
    Route::delete('/delete' , 'destroy')->name('delete');
});

Route::controller(UserController::class)->group(function(){
    Route::get('/user' , 'index')->name('user');
});


