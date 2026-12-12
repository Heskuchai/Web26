<?php

use App\Http\Controllers\Api\ExternalApiController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tasks', TaskController::class);

Route::get('external/tasks', [ExternalApiController::class, 'index']);
Route::get('external/tasks/{id}', [ExternalApiController::class, 'show'])->whereNumber('id');
Route::post('external/tasks', [ExternalApiController::class, 'store']);
