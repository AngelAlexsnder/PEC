
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/escolar', function () {
    return view('escolar');
})->name('escolar');

Route::get('/chalco', function () {
    return view('chalco');
})->name('chalco');