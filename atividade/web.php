<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AtividadeController;

Route::get('/', function () {
    return view('welcome');
});

//  Rotas para os exercícios
Route::get('/ex1', [AtividadeController::class, 'ex1']);
Route::get('/ex2', [AtividadeController::class, 'ex2']);
Route::get('/ex3', [AtividadeController::class, 'ex3']);
Route::get('/ex4', [AtividadeController::class, 'ex4']);
Route::get('/ex5', [AtividadeController::class, 'ex5']);
Route::get('/ex6', [AtividadeController::class, 'ex6']);
Route::get('/ex7', [AtividadeController::class, 'ex7']);
Route::get('/ex8', [AtividadeController::class, 'ex8']);
Route::get('/ex9', [AtividadeController::class, 'ex9']);
Route::get('/ex10', [AtividadeController::class, 'ex10']);
