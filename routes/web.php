<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/carrito', 'paginas.carrito');
Route::view('/catalogo', 'paginas.catalogo');
Route::view('/detalles-producto', 'paginas.detalles-producto');
Route::view('/gestion', 'paginas.gestion');
Route::view('/index', 'paginas.index');
Route::view('/inicio-sesion', 'paginas.Inicio-sesion');
Route::view('/ofertas', 'paginas.ofertas');
Route::view('/pagos', 'paginas.pagos');
Route::view('/politicas', 'paginas.politicas');
Route::view('/usuario', 'paginas.usuario');

// 👇 Mostrar formulario de registro (crear-cuenta)
Route::get('/crear-cuenta', [UserController::class, 'showRegistrationForm'])->name('register.form');

// 👇 Procesar datos del formulario
Route::post('/register', [UserController::class, 'register'])->name('register.submit');
