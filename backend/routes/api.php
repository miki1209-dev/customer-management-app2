<?php

use App\Http\Controllers\Api\CustomerController;
use Illuminate\Support\Facades\Route;

Route::controller(CustomerController::class)->group(function () {
	Route::get('/customers', 'index')->name('api.customers.index');
	Route::post('/customers', 'store')->name('api.customers.store');
	Route::get('/customers/{customer}', 'show')->name('api.customers.show');
	Route::put('/customers/{customer}', 'update')->name('api.customers.update');
	Route::delete('/customers/{customer}', 'destroy')->name('api.customers.destroy');
});
