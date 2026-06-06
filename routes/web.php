<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/productos',[ProductoController::class, 'index'])->name('productos.index');

Route::get('/proveedores',[ProveedorController::class, 'index'])->name('proveedores.index');
