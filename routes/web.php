<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BookIssuanceController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Books routes
Route::resource('books', BookController::class);

// Members routes
Route::resource('members', MemberController::class);

// Issuances routes
Route::resource('issuances', BookIssuanceController::class);
Route::post('issuances/{id}/return', [BookIssuanceController::class, 'returnBook'])->name('issuances.return');

// Home route
Route::get('/', [BookController::class, 'index'])->name('home');
