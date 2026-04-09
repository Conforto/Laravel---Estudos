<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\ProdutoController;
use App\Http\Middleware\VerifyCsrfToken;

Route::post('/produtos', [ProdutoController::class, 'store'])
    ->withoutMiddleware([VerifyCsrfToken::class]);
