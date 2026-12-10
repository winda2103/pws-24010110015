<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DistrictController;

// Endpoint User
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Province
Route::apiResource('provinces', ProvinceController::class);

// City
Route::apiResource('cities', CityController::class);

// Menampilkan semua City berdasarkan Province.
Route::get(
    '/provinces/{provinceId}/cities',
    [CityController::class, 'byProvince']
);

// District
Route::apiResource('districts', DistrictController::class);

// Menampilkan semua District berdasarkan City.
Route::get(
    '/cities/{cityId}/districts',
    [DistrictController::class, 'byCity']
);