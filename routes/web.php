<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartamentosController;
use App\Http\Controllers\EmpleadosController;
use App\Http\Controllers\Home;

// Route::get('/', function () {
//     return view('welcome');
// });


// Rutas para Departamentos
Route::get('/', [Home::class, 'index']);
Route::get('/departamentos', [DepartamentosController::class, 'index']);
Route::get('/departamentos/create', [DepartamentosController::class, 'create']);
Route::post('/departamentos', [DepartamentosController::class, 'store']);
Route::get('/departamentos/show/{departamentos}', [DepartamentosController::class, 'show']);
Route::get('/departamentos/edit/{departamentos}', [DepartamentosController::class, 'edit']);
Route::put('/departamentos/update/{departamentos}', [DepartamentosController::class, 'update']);
Route::delete('/departamentos/delete/{departamentos}', [DepartamentosController::class, 'destroy']);

// Rutas para Empleados
Route::get('/empleados', [EmpleadosController::class, 'index']);
Route::get('/empleados/create', [EmpleadosController::class, 'create']);
Route::post('/empleados', [EmpleadosController::class, 'store']);
Route::get('/empleados/show/{empleados}', [EmpleadosController::class, 'show']);
Route::get('/empleados/edit/{empleados}', [EmpleadosController::class, 'edit']);
Route::put('/empleados/update/{empleados}', [EmpleadosController::class, 'update']);
Route::delete('/empleados/delete/{empleados}', [EmpleadosController::class, 'destroy']);