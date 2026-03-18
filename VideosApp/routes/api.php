<?php

use App\Http\Controllers\ApiMultimediaController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rutes públiques (No necessiten login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/multimedia', [ApiMultimediaController::class, 'index']); // Tothom pot veure els vídeos
Route::get('/multimedia/{id}', [ApiMultimediaController::class, 'show']); 

// Rutes protegides (Necessiten login i token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Rutes per crear, modificar i esborrar vídeos
    Route::post('/multimedia', [ApiMultimediaController::class, 'store']);
    Route::put('/multimedia/{id}', [ApiMultimediaController::class, 'update']);
    Route::delete('/multimedia/{id}', [ApiMultimediaController::class, 'destroy']);
    
    // Et retorna la informació de l'usuari que està loguejat actualment
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
