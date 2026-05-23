<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

JsonApiRoute::server('v1')
    ->prefix('v1')
    ->resources(function ($server) {
        $server->resource('countries', JsonApiController::class)
            ->middleware([
                'store' => 'auth:sanctum',
                'update' => 'auth:sanctum',
                'destroy' => 'auth:sanctum',
            ])
            ->relationships(function ($relations) {
                $relations->hasMany('states')->readOnly();
            });

        $server->resource('states', JsonApiController::class)
            ->middleware([
                'store' => 'auth:sanctum',
                'update' => 'auth:sanctum',
                'destroy' => 'auth:sanctum',
            ])
            ->relationships(function ($relations) {
                $relations->hasMany('cities')->readOnly();
            });

        $server->resource('cities', JsonApiController::class)
            ->middleware([
                'store' => 'auth:sanctum',
                'update' => 'auth:sanctum',
                'destroy' => 'auth:sanctum',
            ]);
    });
