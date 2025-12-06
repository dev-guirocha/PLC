<?php

use App\Http\Controllers\Api\Bicho\BichoApostaController;
use Illuminate\Support\Facades\Route;

Route::get('/apostas', [BichoApostaController::class, 'index']);
Route::post('/apostas', [BichoApostaController::class, 'store']);

