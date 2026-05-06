<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('departments/{id}/employee_count', [DepartmentController::class, 'employeeCount']);
    Route::get('departments/{id}/average_salary', [DepartmentController::class, 'averageSalary']);
    Route::get('departments/{id}/total_projects', [DepartmentController::class, 'totalProjects']);
    Route::apiResource('departments', DepartmentController::class);
    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('project', ProjectController::class);
    Route::post('register', [AuthController::class, 'register']);
    Route::get('User', function (Request $request) {
        return $request->user();
    });
});