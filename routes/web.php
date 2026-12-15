<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleatController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return 'Hola, PixelStock!';
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');
