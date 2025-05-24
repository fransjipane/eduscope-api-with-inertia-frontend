<?php

use App\Http\Controllers\ApiCategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/categories', [ApiCategoryController::class, 'getCategories']);
Route::get('/categories/{id}', [ApiCategoryController::class, 'getNewsitemsByCategory']);
Route::post('/categories', [ApiCategoryController::class, 'addCategory']);
Route::patch('/categories/{id}', [ApiCategoryController::class, 'updateCategory']);
Route::delete('/categories/{id}', [ApiCategoryController::class, 'deleteCategory']);
