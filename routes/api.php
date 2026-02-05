<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testController;
use App\Http\Controllers\ClienteController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/teste',[testController::class,'envia_teste']);

Route::get('/soma',[testController::class,'soma']);


                //--carros--//

Route::post('/salva_carro',[testController::class,'salva_carro']);

Route::get('/exibe_carro/{id}', [testController::class, 'exibe_carro']); 

Route::get('/todos_carros',[testController::class,'todos_carros']);



                //--clientes--//

Route::post('/salva_cliente',[ClienteController::class,'salva_cliente']);

Route::get('/exibe_cliente/{id}', [ClienteController::class, 'exibe_cliente']); 

Route::get('/todos_clientes',[ClienteController::class,'todos_clientes']);