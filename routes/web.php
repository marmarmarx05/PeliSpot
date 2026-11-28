<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('index', function() {
    return view(index);
});

Route::prefix('api')->group(function () {
    Route::post('register', function () {

    });
    Route::get('login', function () {
        return view(vista_login);
    });
    Route::post('login', function () {

    });
    Route::get('items', function () {
        return view(vista_items);
    });
    Route::post('login', function () {

    });
    Route::put('items/{id}', function () {
        
    });
    Route::delete('items/{id}', function () {
        
    });
});