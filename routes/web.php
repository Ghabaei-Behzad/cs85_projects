<?php

use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
});

*/


 Route::get('/', function () {
    return "This is Behzad Ghabaei's first Larvel app!";
});


Route::get('/module2a/price_engine_refactored.php', function () {
     require base_path('module2a/price_engine_refactored.php');
});

