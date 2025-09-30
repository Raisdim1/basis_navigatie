<?php

use Illuminate\Support\Facades\Route;

// Homepagina
Route::get('/', function () {
    return view('home');
})->name('home');

// Films pagina
Route::get('/movies', function () {
    return view('movies');
})->name('movies');

// Series pagina
Route::get('/series', function () {
    return view('series');
})->name('series');
