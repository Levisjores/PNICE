<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// permet de gérer toutes les routes côté client avec Vue.js
// elle doit être placée en dernier pour ne pas interférer avec les autres routes Laravel
Route::get('/{any}', function () {
    return view('welcome'); // ta vue principale qui contient <div id="app"></div>
})->where('any', '.*');

