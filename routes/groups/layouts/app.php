<?php


use App\Http\Controllers\Layouts\ApplicationController;
use Illuminate\Support\Facades\Route;

// Rota catch-all - captura tudo que não foi capturado antes
// IMPORTANTE: Esta rota deve ser a ÚLTIMA a ser registrada
Route::get('{view}', ApplicationController::class)->where('view', '(.*)');
