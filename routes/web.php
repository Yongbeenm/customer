<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
Route::get('/', function () {
return redirect()->route('appointments.index');
});
Route::resource('customers', CustomerController::class);
Route::resource('services', ServiceController::class);
Route::resource('appointments', AppointmentController::class);