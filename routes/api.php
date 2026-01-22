<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendasController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('users')->group(function (){
    Route::post('/login',[UserController::class, 'login']);
    Route::get('/getUsers',[UserController::class, 'getUsers']);
    Route::get('/getAllUsers',[UserController::class, 'getAllUsers']);
});

Route::prefix('vendas')->group(function (){
    Route::get('/get',[VendasController::class,'getValorTotal']);
    Route::get('/getPedidos',[VendasController::class,'getPedidos']);
    Route::get('/valorMedio',[VendasController::class,'valorMedio']);
    Route::get('/ultimasVendas',[VendasController::class,'ultimasVendas']);
    Route::get('/allVendas',[VendasController::class,'allVendas']);
    Route::post('updateVenda',[VendasController::class, 'updateVenda']);
});