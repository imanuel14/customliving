<?php

use App\Http\Controllers\CustomProjectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StoreContactMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/collection', [HomeController::class, 'collection'])->name('collection');
Route::get('/custom-project', [CustomProjectController::class, 'index'])->name('custom-project');
Route::get('/custom-project/{customProject}', [CustomProjectController::class, 'show'])->name('custom-project.show');
Route::get('/material', [MaterialController::class, 'index'])->name('material');
Route::get('/material/{material:slug}', [MaterialController::class, 'show'])->name('material.show');
Route::get('/products/{produk}', [ProdukController::class, 'show'])->name('products.show');
Route::post('/contact-messages', StoreContactMessageController::class)
    ->middleware('throttle:5,1')
    ->name('contact-messages.store');
