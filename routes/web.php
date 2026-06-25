<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PredictionController;

// Shows the form
Route::get('/', [PredictionController::class, 'index']);

// Handles the form submission
Route::post('/predict', [PredictionController::class, 'predictCrop'])->name('predict.crop');