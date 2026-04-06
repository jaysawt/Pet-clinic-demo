<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\ClinicController;
use App\Http\Controllers\Api\ClinicDoctorController;

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::middleware('admin')->group(function(){
        Route::apiResource('doctor', DoctorController::class);
        Route::apiResource('clinic-admin', ClinicController::class)->except(['show']);
        Route::prefix('clinic-admin/{clinic}')->group(function(){
            Route::get('/doctors', [ClinicDoctorController::class, 'getDoctors']);
            Route::post('/doctors', [ClinicDoctorController::class, 'assignDoctor']);
            Route::get('/doctors/{doctor}', [ClinicDoctorController::class, 'getDoctor']);
            Route::put('/doctors/{doctor}', [ClinicDoctorController::class, 'updateDoctor']);
            Route::delete('/doctors/{doctor}', [ClinicDoctorController::class, 'removeDoctor']);
        });
    });

    Route::middleware('role:admin,user')->group(function(){
        Route::get('clinic-admin/{clinic}', [ClinicController::class, 'show']);

        Route::prefix('clinic-admin/{clinic}')->group(function () {
            Route::get('/doctors', [ClinicDoctorController::class, 'getDoctors']);
        });
    });
});

Route::post('/signup', [AuthController::class, 'signup']);
Route::middleware('throttle:5,1')->post('/login', [AuthController::class, 'login']);