<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('products', function () {
   echo 'List of products';
});

Route::get('products/{id}', function ($id) {
    echo 'Product ID: ' . $id;
});

Route::get('cart', function () {
    echo 'Shopping cart';
});

Route::get('checkout', function () {
    echo 'Checkout page';
});