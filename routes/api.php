<?php

use App\Http\Controllers\Api\TinController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/tin-theo-loai/{loaitin_id}', [TinController::class, 'getTinTheoLoai']);
Route::get('/tin-chi-tiet/{id}', [TinController::class, 'getChiTietTin']);
