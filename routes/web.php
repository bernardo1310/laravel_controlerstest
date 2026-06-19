<?php

use App\Http\Controllers\TesteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CentroAcademicoController;
use App\Http\Controllers\VendasController;

Route::get('/teste', function () {
    return ('get');
});

Route::post('/teste', function () {
    return ('post');
});

Route::put('/teste', function () {
    return ('put');
});

Route::patch('/teste', function () {
    return ('patch');
});

Route::delete('/teste', function () {
    return ('delete');
});

Route::get('/controlador', [TesteController::class, 'index']);

Route::get('/tabnovo/{t?}', [TesteController::class, 'tabela']);

Route::get('/ca', [CentroAcademicoController::class, 'index']);

Route::get('/ca/mostrarMembro/{nome?}', [CentroAcademicoController::class, 'mostrarMembro']);

Route::get('/vendas/parcelamento/{vezes?}/{valor?}', [VendasController::class, 'parcelamento']);