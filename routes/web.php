<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\PainelController;
use App\Http\Controllers\PecaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VendedorController;
use Illuminate\Support\Facades\Route;

// Gestão (apenas administradores)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [PainelController::class, 'admin'])->name('painel');
    Route::get('/pecas', [PainelController::class, 'pecas'])->name('pecas.index');
    Route::get('/compras', [PainelController::class, 'compras'])->name('compras');

    Route::resource('categorias', CategoriaController::class)
        ->parameters(['categorias' => 'categoria'])
        ->except(['index', 'show']);

    Route::resource('pecas', PecaController::class)
        ->parameters(['pecas' => 'peca'])
        ->except(['index', 'show']);
});

// Área pública
Route::redirect('/', '/pecas');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::get('/pecas', [PecaController::class, 'index'])->name('pecas.index');
Route::get('/pecas/{peca}', [PecaController::class, 'show'])->name('pecas.show');
Route::get('/contactos', [ContactoController::class, 'index'])->name('contactos');
Route::post('/contactos', [ContactoController::class, 'enviar'])
    ->middleware('throttle:5,1')->name('contactos.enviar');

// Utilizadores autenticados
Route::get('/dashboard', [PainelController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
    Route::post('/pecas/{peca}/comprar', [CompraController::class, 'store'])->name('compras.store');

    Route::prefix('vender')->name('vender.')->group(function () {
        Route::get('/', [VendedorController::class, 'index'])->name('index');
        Route::get('/nova', [VendedorController::class, 'create'])->name('create');
        Route::post('/', [VendedorController::class, 'store'])->name('store');
        Route::get('/{peca}/editar', [VendedorController::class, 'edit'])->name('edit');
        Route::put('/{peca}', [VendedorController::class, 'update'])->name('update');
        Route::delete('/{peca}', [VendedorController::class, 'destroy'])->name('destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
