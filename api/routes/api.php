<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabInventoryController;
use App\Http\Controllers\LabInventoryAlertEmailController;

use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Inventory Routes
    Route::get('/lab/inventory', [LabInventoryController::class, 'index']);
    Route::post('/lab/inventory', [LabInventoryController::class, 'store']);
    Route::put('/lab/inventory/{id}', [LabInventoryController::class, 'update']);
    Route::delete('/lab/inventory/{id}', [LabInventoryController::class, 'destroy']);
    Route::get('/lab/inventory/{id}/movements', [LabInventoryController::class, 'getMovements']);
    Route::post('/lab/inventory/{id}/movements', [LabInventoryController::class, 'storeMovement']);
    Route::delete('/lab/inventory/{id}/movements', [LabInventoryController::class, 'deleteMovements']);

    // Alerts
    Route::get('/lab/inventory-alerts', [LabInventoryAlertEmailController::class, 'index']);
    Route::post('/lab/inventory-alerts', [LabInventoryAlertEmailController::class, 'store']);
    Route::put('/lab/inventory-alerts/{id}', [LabInventoryAlertEmailController::class, 'update']);
    Route::delete('/lab/inventory-alerts/{id}', [LabInventoryAlertEmailController::class, 'destroy']);

    // Users
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index']);
    Route::post('/users', [\App\Http\Controllers\UserController::class, 'store']);
    Route::put('/users/{id}', [\App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/users/{id}', [\App\Http\Controllers\UserController::class, 'destroy']);
});
