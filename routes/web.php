<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\CountryController;

Route::get('/', function () {
    return view('welcome');
});

// School registration routes
Route::resource('school-registration', RegistrationController::class);

//
Route::get('get-country-states/{id}', [CountryController::class, 'getCountryStates']);
Route::get('get-state-cities/{id}', [CountryController::class, 'getStateCities']);
