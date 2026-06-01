<?php

use App\Http\Controllers\Api\LicenseApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [LicenseApiController::class, 'register']);
Route::post('/login', [LicenseApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [LicenseApiController::class, 'user']);
    Route::post('/license/request-extension', [LicenseApiController::class, 'requestExtension']);
    Route::post('/license/mark-notified', [LicenseApiController::class, 'markNotified']);
});
