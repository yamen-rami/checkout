<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

Route::get('/',[ProductController::class, 'index'])->name("product.index");
Route::post('/checkout',[ProductController::class, 'checkout'])->name("product.checkout");
Route::get('/create',[ProductController::class, 'create'])->name("product.create");
Route::post('/store',[ProductController::class, 'store'])->name("product.store");
Route::get('/edit/{product}/',[ProductController::class, 'edit'])->name("product.edit");
Route::patch('/update/{product}',[ProductController::class, 'update'])->name("product.update");
Route::delete('/destroy/{product}',[ProductController::class, 'destroy'])->name("product.destroy");

