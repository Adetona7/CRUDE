<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('staff', [StaffController::class, 'index']);
Route::post('register', [StaffController::class, 'store']);
Route::post('update/{id}', [StaffController::class, 'update']);  
Route::get('find/{id}', [StaffController::class, 'show']);
Route::delete('delete/{id}', [StaffController::class, 'delete']);
Route::delete('delete_all', [StaffController::class, 'delete_all']);