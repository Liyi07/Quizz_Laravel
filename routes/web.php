<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/quarter', [ConsultasController::class, 'Quarter']);
Route::get('/company', [ConsultasController::class, 'Company']);
Route::get('/service', [ConsultasController::class, 'Service']);
Route::get('/armyCorp', [ConsultasController::class, 'ArmyCorp']);
Route::get('/soldier', [ConsultasController::class, 'Soldier']);
Route::get('/soldierService', [ConsultasController::class, 'SoldierService']);
