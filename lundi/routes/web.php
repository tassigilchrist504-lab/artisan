<?php

use Illuminate\Support\Facades\Route;
Use App\Http\Controllers\EleveController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/eleves', [EleveController::class, 'index'] );
