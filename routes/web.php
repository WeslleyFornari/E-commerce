<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/finalizar',  [ProdutoController::class, 'finalizarCarrinho'])->name('produtos.finalizar_carrinho');

});

    Route::get('/', [ProdutoController::class, 'index'])->name('home');

    Route::name('produtos.')->prefix('produtos')->controller(ProdutoController::class)->group(function () {

        Route::get('/carrinho/adicionar/{id}', 'adicionarCarrinho')->name('adicionar_carrinho');
        Route::get('/carrinho', 'verCarrinho')->name('ver_carrinho');
        Route::get('/carrinho/excluir/{id}', 'excluirCarrinho')->name('excluir_carrinho');
      //  Route::post('/finalizar', 'finalizarCarrinho')->name('finalizar_carrinho');
    });

    Route::name('pedidos.')->prefix('pedidos')->controller(PedidoController::class)->group(function () {

        Route::get('/minhas_compras', 'minhasCompras')->name('minhas_compras');
        Route::get('/detalhes/{id}', 'detalhes')->name('detalhes');

        Route::get('/pagar', 'pagar')->name('pagar');
    });

    Route::name('categorias.')->prefix('categorias')->controller(CategoriaController::class)->group(function () {

        Route::get('/categoria', 'index')->name('lista');
        Route::get('/categoria/tipo/{id}', 'tipo')->name('tipo');
        Route::put('/updateEnderecos/{id?}', 'updateEnderecos')->name('updateEnderecos');
    });

    Route::get('/teste', function () {
        return view('teste');
    })->name('teste');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

//});

require __DIR__ . '/auth.php';
