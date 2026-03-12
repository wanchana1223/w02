<?php

use Illuminate\Support\Facades\Route;

// แสดงหน้า Home
Route::get('/', function () {
    return view('home');
});

// แสดงหน้า About
Route::get('/about', function () {
    return view('about');
});