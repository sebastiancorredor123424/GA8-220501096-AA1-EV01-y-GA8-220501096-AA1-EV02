<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| 
|
*/

Route::post('/register', [UserController::class, 'register']);

// Rutas públicas de usuario
Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::get('usuarios', [UserController::class, 'index']);
Route::put('usuarios/{id}', [UserController::class, 'update']);
Route::delete('usuarios/{id}', [UserController::class, 'destroy']);
Route::post('logout', [UserController::class, 'logout']);

Route::get('/productos', [ProductoController::class, 'index']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::apiResource('productos', ProductoController::class);


Route::get('/categorias', [CategoriaController::class, 'index']);
Route::post('/categorias', [CategoriaController::class, 'store']);
