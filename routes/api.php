<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\JobPostingController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApplicationNoteController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('companies', CompanyController::class);
Route::apiResource('job-postings', JobPostingController::class);
Route::apiResource('applications', ApplicationController::class);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('applications', ApplicationController::class);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource(
        'applications.notes',
        ApplicationNoteController::class
    )->except(['create', 'edit']);
});