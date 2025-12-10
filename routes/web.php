<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Loader\Configurator\RoutesReference;

Route::get('/', function () {
    return view('home');
});

Route::get('/sustainability', function () {
    return view('sustainability');
});

Route::get('/contacts', function () {
    return view('contacts');
});