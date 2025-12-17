<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/', [AuthController::class,'showLogin']);
Route::post('/', [AuthController::class, 'login']);

Route::get('/home', function () {
    return view('home');
})->middleware('auth');

Route::get('/list', function () {
    return view('list');
})->middleware('auth');

Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->get('/perfil', function () {
    return view('perfil');
});