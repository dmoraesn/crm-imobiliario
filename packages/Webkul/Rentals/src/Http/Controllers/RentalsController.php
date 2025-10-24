<?php

namespace Webkul\Rentals\Http\Controllers;

use Illuminate\Http\Request;
use Webkul\Admin\Http\Controllers\Controller;

class RentalsController extends Controller
{
    /**
     * Mostra a página index (listagem) de Aluguéis.
     */
    public function index()
    {
        // Vamos apenas retornar uma view por enquanto
        return view('rentals::admin.index');
    }
}