<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// 1. Rutas públicas (no requieren token Bearer)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/orders/track', [OrderController::class, 'trackOrder']);

// 2. Rutas protegidas con Sanctum (requieren Authorization: Bearer <TOKEN>)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Administración de usuarios: únicamente Admin
    Route::middleware('role:Admin,Administrator,Administrador')->group(function () {
        Route::apiResource('users', UserController::class);
    });

    // Consulta de pedidos: todos los roles operativos y Admin
    Route::middleware('role:Admin,Administrator,Administrador,Sales,Ventas,Warehouse,Almacén,Route,Ruta,Purchasing,Compras')->group(function () {
        Route::get('/orders/archived', [OrderController::class, 'archived']);
        Route::get('/orders/invoice/{invoice}', [OrderController::class, 'searchByInvoice']);
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
    });

    // Crear y eliminar pedidos: únicamente Admin y Sales/Ventas
    Route::middleware('role:Admin,Administrator,Administrador,Sales,Ventas')->group(function () {
        Route::post('/orders', [OrderController::class, 'store']);
        Route::delete('/orders/{order}', [OrderController::class, 'destroy']);
    });

    // Actualizar pedidos / estados: Admin, Sales/Ventas, Warehouse/Almacén y Route/Ruta
    Route::middleware('role:Admin,Administrator,Administrador,Sales,Ventas,Warehouse,Almacén,Route,Ruta')->group(function () {
        Route::put('/orders/{order}', [OrderController::class, 'update']);
        Route::patch('/orders/{order}', [OrderController::class, 'update']);
    });
});