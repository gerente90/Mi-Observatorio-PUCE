<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\DashboardController;
use Mockery\Generator\Parameter;
Route::get('/', function () {
    return view('layouts.app');
    
});

Route::resource('usuarios', UsuarioController::class);
Route::resource('sectores',SectorController::class) ->parameters(['sectores' => 'sector']);

Route::get('/dashboard/kpis', [DashboardController::class, 'kpis'])->name('dashboard.kpis');
Route::get('/dashboard/kpis-data', [DashboardController::class, 'kpisData'])->name('dashboard.kpis.data');
