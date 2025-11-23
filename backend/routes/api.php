<?php

use App\Http\Controllers\FingerprintController;
use Illuminate\Support\Facades\Route;

Route::post('/fingerprint/event', [FingerprintController::class, 'getEvent']);

