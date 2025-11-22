<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\LoanController as UserLoanController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::get('/', [UserBookController::class,'index'])->name('home');

Route::middleware(['auth'])->group(function(){
    Route::get('/books/{book:slug}', [UserBookController::class,'show'])->name('books.show');

    // wishlist
    Route::post('/books/{book}/wishlist', [WishlistController::class,'toggle'])->name('books.wishlist');

    // user loans
    Route::post('/books/{book}/borrow', [UserLoanController::class,'requestLoan'])->name('books.borrow');
    Route::get('/my-loans', [UserLoanController::class,'index'])->name('user.loans.index');
    Route::post('/loans/{loan}/return', [UserLoanController::class,'return'])->name('user.loans.return');

    // profile
    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class,'update'])->name('profile.update');
});

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

    Route::resource('books', AdminBookController::class)->except(['show']);
    Route::get('loans', [AdminLoanController::class,'index'])->name('loans.index');
    Route::post('loans/{loan}/approve', [AdminLoanController::class,'approve'])->name('loans.approve');
    Route::post('loans/{loan}/return', [AdminLoanController::class,'markReturned'])->name('loans.return');
    Route::post('loans/{loan}/extend', [AdminLoanController::class,'extend'])->name('loans.extend');
});
