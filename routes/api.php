<?php

use App\Http\Controllers\Api\PetController;
use Illuminate\Support\Facades\Route;


Route::get('/pets', [PetController::class, 'index']);
Route::get('/pets/{pet}', [PetController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/pets', [PetController::class, 'store']);
    Route::put('/pets/{pet}', [PetController::class, 'update']);
    Route::delete('/pets/{pet}', [PetController::class, 'destroy']);
});
