<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('employees', EmployeeController::class);
Route::get('employees/{employee}/payroll', [EmployeeController::class, 'showPayroll']);
Route::get('payroll', [EmployeeController::class, 'payroll']);