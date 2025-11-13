<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

Route::apiResource('products', ProductController::class);
Route::post('transactions', [TransactionController::class, 'store']);
