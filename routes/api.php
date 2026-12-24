<?php

use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name('api.logout');

Route::apiResource('news', ArticleController::class)
    ->parameters(['news' => 'article'])
    ->names('api.news')
    ->middleware('auth:sanctum')
    ->middlewareFor('show', 'article.view');
