<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Ruta por defecto (pantalla de bienvenida)
Route::get('/', function () {
    return view('welcome');
});

// Ruta para el CRUD de productos
Route::resource('products', ProductController::class);
