<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', function () {
    return view('index'); 
});

Route::get('/servicios', function () {
    return view('servicios');
});

Route::get('/equipo', function () {
    return view('equipo');
});