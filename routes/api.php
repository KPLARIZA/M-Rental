<?php

use App\Http\Controllers\Api\GownController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Gown API Routes for FlutterFlow (Read-only)
Route::get('/gowns', [GownController::class, 'index']);
Route::get('/gowns/{gown}', [GownController::class, 'show']);
