<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;

// Rota inicial (welcome)
Route::get('/', function () {
    return view('welcome');
});

// Rotas do produto
Route::get('/produto', [ProdutoController::class, 'show'])->name('produto.show');
Route::post('/produto', [ProdutoController::class, 'store'])->name('produto.store');
