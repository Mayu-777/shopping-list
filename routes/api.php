<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShoppingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/shopping', [ShoppingController::class, 'getItems']);

Route::patch('/shopping/{id}/completed', [ShoppingController::class, 'updateCompleted']);

Route::post('/shopping', [ShoppingController::class, 'addItem']);
