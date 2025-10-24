<?php

use Illuminate\Support\Facades\Route;
use Webkul\Rentals\Http\Controllers\RentalsController;

// Rotas do Admin
Route::group(['middleware' => ['web', 'user'], 'prefix' => 'admin/rentals'], function () {
    Route::controller(RentalsController::class)->group(function () {
        Route::get('', 'index')->name('admin.rentals.index');
    });
});