<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewGatewayController;

Route::apiResource('products', ProductController::class);

Route::get('/reviews', [ReviewGatewayController::class, 'index']);
Route::get('/reviews/{id}', [ReviewGatewayController::class, 'show'])->whereNumber('id');
Route::get('/reviews/product/{productId}', [ReviewGatewayController::class, 'byProduct'])->whereNumber('productId');
Route::post('/reviews', [ReviewGatewayController::class, 'store']);
Route::put('/reviews/{id}', [ReviewGatewayController::class, 'update'])->whereNumber('id');
Route::delete('/reviews/{id}', [ReviewGatewayController::class, 'destroy'])->whereNumber('id');
