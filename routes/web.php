<?php

use Illuminate\Support\Facades\Route;
use Webkul\Rentals\Http\Controllers\RentalsController;

// Rotas do Admin para o pacote Rentals
Route::group(['middleware' => ['web', 'user'], 'prefix' => config('app.admin_path', 'admin') . '/rentals'], function () {

    // Rota principal (index)
    Route::controller(RentalsController::class)->group(function () {
        Route::get('', 'index')->name('admin.rentals.index');

        // Adicione outras rotas aqui (create, store, edit, update, destroy) conforme necessário
        // Route::get('create', 'create')->name('admin.rentals.create');
        // Route::post('create', 'store')->name('admin.rentals.store');
        // Route::get('edit/{id}', 'edit')->name('admin.rentals.edit');
        // Route::put('edit/{id}', 'update')->name('admin.rentals.update');
        // Route::delete('{id}', 'destroy')->name('admin.rentals.destroy');
    });

});
