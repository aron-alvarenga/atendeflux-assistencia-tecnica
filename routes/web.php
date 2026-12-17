<?php

use App\Http\Controllers\AceitarConviteController;
use App\Http\Controllers\ConviteController;
use App\Http\Controllers\DesignSystemController;
use App\Http\Controllers\LojaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::view('/', 'home')->name('home');

    // Administração da loja. As permissões ficam nas policies (técnico recebe 403).
    Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
    Route::put('/usuarios/{user}/papel', [UserController::class, 'update'])->name('users.update');
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::post('/convites', [ConviteController::class, 'store'])->middleware('throttle:convites')->name('convites.store');
    Route::post('/convites/{convite}/reenviar', [ConviteController::class, 'resend'])->middleware('throttle:convites')->name('convites.resend');
    Route::delete('/convites/{convite}', [ConviteController::class, 'destroy'])->name('convites.destroy');

    Route::get('/configuracoes', [LojaController::class, 'edit'])->name('loja.edit');
    Route::put('/configuracoes', [LojaController::class, 'update'])->name('loja.update');
    Route::get('/plano', [LojaController::class, 'plano'])->name('loja.plano');
});

// Aceite de convite: aberto a quem ainda não tem conta.
Route::middleware('guest')->group(function () {
    Route::get('/convite/{token}', [AceitarConviteController::class, 'show'])->name('convites.aceitar');
    Route::post('/convite/{token}', [AceitarConviteController::class, 'store'])
        ->middleware('throttle:convite-aceite')
        ->name('convites.aceitar.store');
});

// Vitrine dos componentes: só responde em ambiente local (404 nos demais).
Route::controller(DesignSystemController::class)->prefix('design-system')->group(function () {
    Route::get('/', 'index')->name('design-system');
    Route::get('/layouts/{layout}', 'layout')->whereIn('layout', ['auth', 'public'])->name('design-system.layout');
});
