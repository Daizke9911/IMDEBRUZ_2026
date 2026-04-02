<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\TestController;
use App\Http\Controllers\Api\V1\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Esta ruta será accesible en: tu-dominio.com/api/v1/test-data
Route::get('/v1/test-data', [TestController::class, 'getData']);

Route::get('/v1/products', [ProductController::class, 'index']);

Route::post('/v1/products/store', [ProductController::class, 'store']);

Route::put('/v1/products/{id}', [ProductController::class, 'update']);

Route::delete('/v1/products/{id}', [ProductController::class, 'destroy']);