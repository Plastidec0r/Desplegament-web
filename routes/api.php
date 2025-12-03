<?php

use App\Http\Controllers\Api\MovieApiController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return ['message' => 'pong'];
});

Route::get('/movies', [MovieApiController::class, 'index']);
Route::get('/test', function () {
    return ['status' => 'OK'];
});