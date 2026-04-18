<?php

use App\Http\Controllers\CuentaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('cuentas', CuentaController::class);
Route::get('cuentas-resumen', [CuentaController::class, 'resumen']);