<?php

use Illuminate\Http\Request;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//rutas de products
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);


Route::post('/users/create', [UserController::class, 'create']);
Route::get('/users', [UserController::class, 'index']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::get('/users/{id}', [UserController::class, 'show']);

//todas las rutas de roles
Route::apiResource('roles', App\Http\Controllers\RoleController::class);
//todas las rutas de orders
Route::apiResource('orders', App\Http\Controllers\OrderController::class);
//todas las rutas de products
Route::apiResource('products', App\Http\Controllers\ProductController::class);
//todas las rutas de users
Route::apiResource('users', App\Http\Controllers\UserController::class);

