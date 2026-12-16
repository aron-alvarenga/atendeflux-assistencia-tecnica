<?php

use App\Http\Controllers\DesignSystemController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::view('/', 'home')->name('home');
});

// Vitrine dos componentes: só responde em ambiente local (404 nos demais).
Route::controller(DesignSystemController::class)->prefix('design-system')->group(function () {
    Route::get('/', 'index')->name('design-system');
    Route::get('/layouts/{layout}', 'layout')->whereIn('layout', ['auth', 'public'])->name('design-system.layout');
});
