<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ItemController;
use App\Http\Middleware\AdminMiddleware;

// Home page
Route::get('/', [ProductController::class, 'home'])->name('home');

// Auth routes
require __DIR__.'/auth.php';

// My Items + CRUD (مسجلين فقط)
Route::middleware('auth')->group(function () {
    Route::get('/items', [ItemController::class, 'index']);
    Route::post('/items', [ItemController::class, 'store']);
    Route::get('/items/{item}/edit', [ItemController::class, 'edit']);
    Route::put('/items/{item}', [ItemController::class, 'update']);
    Route::delete('/items/{item}', [ItemController::class, 'destroy']);
});

// Admin Routes (اختياري، لكن ممكن تحمي أي route إضافي)
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/items', [ItemController::class, 'allItems']);
});















