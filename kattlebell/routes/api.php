<?php

use App\Http\Controllers\FelszerelesController;
use App\Http\Controllers\HaviberletController;
use App\Http\Controllers\KategoriaController;
use App\Http\Controllers\KolcsonzesController;
use App\Http\Controllers\VendegController;
use App\Models\kolcsonzes;
use App\Models\vendeg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/kategoriak', [KategoriaController::class, 'index']);
Route::get('/felszerelesek', [FelszerelesController::class, 'felszerelesek']);
Route::get('/kolcson', [KolcsonzesController::class, 'kolcsonzes']);
Route::get('/vendeg/{id}', [VendegController::class, 'show']);
Route::post('/ujFelszereles', [FelszerelesController::class, 'store']);
Route::put('/berlet/{id}', [HaviberletController::class, 'update']);
Route::delete('/vendegtorles/{id}', [VendegController::class, 'destroy']);