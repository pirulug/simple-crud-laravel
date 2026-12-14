<?php

use App\Http\Controllers\PersonController;
use Illuminate\Support\Facades\Route;

// Display the people list directly on the root URL "/".
Route::get('/', [PersonController::class, 'index']);

// Route::resource() automatically registers the 7 standard CRUD routes for PersonController:
// GET    /people               -> people.index   (PersonController@index)
// GET    /people/create        -> people.create  (PersonController@create)
// POST   /people               -> people.store   (PersonController@store)
// GET    /people/{person}      -> people.show    (PersonController@show)
// GET    /people/{person}/edit -> people.edit    (PersonController@edit)
// PUT    /people/{person}      -> people.update  (PersonController@update)
// DELETE /people/{person}      -> people.destroy (PersonController@destroy)
Route::resource('people', PersonController::class);
