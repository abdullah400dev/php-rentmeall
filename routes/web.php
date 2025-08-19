<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemsController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewUserMail;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/mail',  function(){
     Mail::to('mu4012618@gmail.com')->send(new NewUserMail());
     dd('done');
});


Route::get('/',  [App\Http\Controllers\Controller::class, 'mainpage']);

Route::get('how-it-works', function(){
    return view('pages.how-it-works');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::prefix('user')->middleware(['user'])->group(function(){
    Route::get('/profile', [App\Http\Controllers\HomeController::class, 'profile']);
    Route::post('/profile', [App\Http\Controllers\HomeController::class, 'update'])->name('user.update');
    Route::get('rent-items', [ItemController::class, 'rentItems']);
    Route::get('borrow-items', [ItemController::class, 'borrowItems']);
    Route::post('borrow-item/{item}', [ItemController::class, 'updateBorrowStatus'])->name('return.confirm');
    Route::post('return-items/{item}', [ItemController::class, 'updateRentStatus'])->name('owner.confirm');
    Route::resource('item', ItemController::class);
    Route::get('/{user?}', [App\Http\Controllers\HomeController::class, 'user']);
});

//Public Item
Route::resource('items', ItemsController::class);
Route::middleware(['auth'])->group(function(){
Route::get('rentel-cancel/{item}', [ItemsController::class, 'rentel_cancel'])->name('rentet.cancel');
Route::get('accept/{item}', [ItemsController::class, 'accept'])->name('accept');
Route::post('bookitem/{item}', [ItemsController::class, 'bookitem'])->name('book.item');
});

Route::prefix('admin')->middleware(['user', 'admin'])->group(function(){
     Route::get('users/', [CategoryController::class, 'users']);
     Route::get('items/', [CategoryController::class, 'items']);
     Route::post('updated/', [CategoryController::class, 'updated']);
     Route::resource('category', CategoryController::class);
    
});

