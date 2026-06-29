<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::get('/', function () {
    return view('hundir_la_flota.index');
});

Route::get('/hundir_la_flota', [GameController::class, 'index']);
Route::post('/hundir_la_flota/insert', [GameController::class, 'register']);
Route::get('/hundir_la_flota/waiting', [GameController::class, 'waiting']);
Route::get('/hundir_la_flota/game', [GameController::class, 'game']);
Route::post('/hundir_la_flota/shoot', [GameController::class, 'shoot']);
Route::post('/hundir_la_flota/shoot-ajax', [GameController::class, 'shootAjax'])->name('shoot.ajax');
Route::get('/hundir_la_flota/estado', [GameController::class, 'getEstado'])->name('game.estado');
Route::post('/hundir_la_flota/abandonar', [GameController::class, 'abandonar'])->name('abandonar');
Route::get('/test-hundir', function() {return 'Ruta de prueba funciona';});
