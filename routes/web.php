<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\ShoppingController;

Route::get('/shopping', [ShoppingController::class, 'index']);

// Route::post('/shopping', [ShoppingController::class, 'store']);

Route::get('/shopping/edit/{id}', [ShoppingController::class, 'edit']);

Route::put('/shopping/{id}', [ShoppingController::class, 'updateItem']);

Route::delete('/shopping/delete/{id}', [ShoppingController::class, 'delete']);

