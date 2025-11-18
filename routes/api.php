<?php

use App\Http\Controllers\ResumeParserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/parse-resume', [ResumeParserController::class, 'parse_resume']);