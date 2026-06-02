<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniformsController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::GET('/',[UniformsController::class,'create']);
Route::POST('/store',[UniformsController::class,'store']);
Route::GET('/show',[UniformsController::class,'show']);
Route::GET('/edit/{id}',[UniformsController::class,'edit']);
Route::POST('/edit/{id}',[UniformsController::class,'update']);
Route::GET('/delete/{id}',[UniformsController::class,'delete']);






