<?php

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\V1\BookController;
use App\Http\Controllers\Api\V1\BorrowController;
use App\Http\Controllers\Api\V1\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Api v1
Route::prefix('v1')->name('v1.')->group(function(){

// public: Auth
Route::prefix('auth')->name('auth.')->group(function(){
    Route::post('register',[AuthController::class, 'register'])->name('register');
    Route::post('login', [AuthController::class, 'login'])->name('login');
});

// protected
Route::middleware('auth:sanctum')->group(function(){
    // Auth
    Route::prefix('auth')->name('auth.')->group(function(){
        Route::post('logout',[AuthController::class, 'logout'])->name('logout');
        Route::get('me',[AuthController::class, 'me'])->name('me');
    });

    // Books
    Route::apiResource('books',BookController::class);

    //Authors
    Route::apiResource('authors',AuthController::class);

    // categories
    Route::apiResource('categories', CategoryController::class);

    // Borrows
    Route::apiResource('borrows',BorrowController::class)->only(['index','store','show']);
    Route::patch('borrows/{borrow}/return',[BorrowController::class, 'returnBook'])->name('borrows.return');
});
});
