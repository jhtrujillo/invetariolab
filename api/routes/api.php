<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabInventoryController;
use App\Http\Controllers\LabInventoryAlertEmailController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProjectController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    // Extra endpoint just to fetch the logged-in user with their profiles
    Route::get('/me', function (Request $request) {
        return $request->user()->load('profiles.modules');
    });

    // Modules for dynamic sidebar
    Route::get('/modules', [ModuleController::class, 'index']);

    // Public projects read endpoint for inventory assignments
    Route::get('/lab/projects', [ProjectController::class, 'index']);

    // Inventory Routes - Protected
    Route::middleware('profile.access:/laboratorio/inventario,read')->group(function () {
        Route::get('/lab/inventory', [LabInventoryController::class, 'index']);
        Route::get('/lab/inventory/alerts/summary', [LabInventoryController::class, 'getAlertsSummary']);
        Route::get('/lab/inventory/{id}/movements', [LabInventoryController::class, 'getMovements']);
        Route::get('/lab/inventory/{id}', [LabInventoryController::class, 'show'])->whereNumber('id');
    });

    Route::middleware('profile.access:/laboratorio/inventario,create')->group(function () {
        Route::post('/lab/inventory', [LabInventoryController::class, 'store']);
        Route::post('/lab/inventory/{id}/movements', [LabInventoryController::class, 'storeMovement']);
    });

    Route::middleware('profile.access:/laboratorio/inventario,edit')->group(function () {
        Route::put('/lab/inventory/{id}', [LabInventoryController::class, 'update']);
    });

    Route::middleware('profile.access:/laboratorio/inventario,delete')->group(function () {
        Route::delete('/lab/inventory/{id}', [LabInventoryController::class, 'destroy']);
        Route::delete('/lab/inventory/{id}/movements', [LabInventoryController::class, 'deleteMovements']);
    });

    // Admin Routes - Protected
    Route::middleware('profile.access:/admin,read')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/profiles', [ProfileController::class, 'index']);
        Route::get('/projects', [ProjectController::class, 'index']);
        Route::get('/lab/inventory-alerts', [LabInventoryAlertEmailController::class, 'index']);
    });

    Route::middleware('profile.access:/admin,create')->group(function () {
        Route::post('/users', [UserController::class, 'store']);
        Route::post('/profiles', [ProfileController::class, 'store']);
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::post('/lab/inventory-alerts', [LabInventoryAlertEmailController::class, 'store']);
    });

    Route::middleware('profile.access:/admin,edit')->group(function () {
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::put('/profiles/{id}', [ProfileController::class, 'update']);
        Route::put('/projects/{id}', [ProjectController::class, 'update']);
        Route::put('/lab/inventory-alerts/{id}', [LabInventoryAlertEmailController::class, 'update']);
    });

    Route::middleware('profile.access:/admin,delete')->group(function () {
        Route::delete('/users/{id}', [UserController::class, 'destroy']);
        Route::delete('/profiles/{id}', [ProfileController::class, 'destroy']);
        Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);
        Route::delete('/lab/inventory-alerts/{id}', [LabInventoryAlertEmailController::class, 'destroy']);
    });
});
