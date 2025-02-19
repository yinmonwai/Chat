<?php

use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Request;


use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/login' , [ApiController::class , 'login']);

Route::post('/register' , [ApiController::class, 'register']);

Route::post('/chat' , [ChatController::class,'chat']);
Route::post('/option' , [ChatController::class,'option']);
