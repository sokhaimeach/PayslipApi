<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\VerifyJwt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware([ApiKeyMiddleware::class, VerifyJwt::class])->group(function () {
    Route::get('/employees', [EmployeeController::class, 'getAllEmployees']);
    Route::get('/employees/{employeeId}', [EmployeeController::class, 'getEmployeeById']);
    Route::post('/employees', [EmployeeController::class, 'createEmployee']);
    Route::put('/employees/{employeeId}', [EmployeeController::class, 'updateEmployee']);
    Route::delete('/employees/{employeeId}', [EmployeeController::class, 'destroy']);
});
