<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);

    Route::resource('profile-company', \App\Http\Controllers\ProfileCompanyController::class)->except(['create', 'edit']);
    Route::resource('members-company', \App\Http\Controllers\MembersController::class)->except(['create', 'edit']);
    Route::resource('blogs-company', \App\Http\Controllers\BlogController::class)->except(['create', 'edit']);
    Route::resource('contact-messages', \App\Http\Controllers\ContactMessageController::class)->except(['create', 'edit']);
    Route::resource('cooperation-company', \App\Http\Controllers\CooperationCompanyController::class)->except(['create', 'edit']);
    Route::resource('facilities-company', \App\Http\Controllers\FasilityController::class)->except(['create', 'edit']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/dashboard', function (Request $request) {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['message' => 'Welcome, Admin!']);
    });
});
