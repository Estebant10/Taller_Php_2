<?php

use App\Http\Controllers\ProductController; // <-- NECESARIO
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['prefix' => 'api'], function () {
    // La ruta de tu taller: /api/products
    Route::apiResource('products', ProductController::class);
});