<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\MuebleController;

Route::get('/', function () {
    return redirect()->route('muebles.index');
});

Route::resource('proveedores', ProveedorController::class);
Route::resource('muebles', MuebleController::class);