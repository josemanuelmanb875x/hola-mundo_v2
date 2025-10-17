<?php

use Illuminate\Support\Facades\Route;

// Ruta principal que redirige a /holamundo
Route::get('/', function () {
    return redirect('/holamundo');
});

// Ruta de tu Hola Mundo bonito
Route::get('/holamundo', function () {
    return view('holamundo');
});
 