<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
// use App\Http\Controllers\Api\ContactController;

// serve la pagina html del portafoglio
Route::get('/', [PortfolioController::class, 'index'])->name('index');


