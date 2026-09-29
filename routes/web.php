<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::get('/', function () {
    return redirect('/hundirlaflota');
});

Route::get(
    '/hundirlaflota',
    [GameController::class, 'index']
);

Route::post(
    '/hundirlaflota/insert',
    [GameController::class, 'register']
);

Route::get(
    '/hundirlaflota/waiting',
    [GameController::class, 'waiting']
);

Route::get(
    '/hundirlaflota/game',
    [GameController::class, 'game']
);

Route::post(
    '/hundirlaflota/shoot-ajax',
    [GameController::class, 'shootAjax']
)->name('shoot.ajax');

Route::get(
    '/hundirlaflota/estado',
    [GameController::class, 'getEstado']
)->name('game.estado');