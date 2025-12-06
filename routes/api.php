<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PredictController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('api')->group(function () {
    // Health check
    Route::get('/health', [PredictController::class, 'health']);
    
    // Prediksi gangguan tidur
    Route::post('/predict', [PredictController::class, 'predict']);
    
    // Ambil semua data untuk training ML
    Route::get('/diagnosas', [PredictController::class, 'getAllDiagnosas']);
});