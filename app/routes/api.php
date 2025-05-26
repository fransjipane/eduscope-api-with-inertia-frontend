<?php

use App\Http\Controllers\ApiCategoryController;
use App\Http\Controllers\ApiNewsitemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/categories', [ApiCategoryController::class, 'getCategories']);
Route::get('/categories/{id}', [ApiCategoryController::class, 'getNewsitemsByCategory'])
    ->whereNumber('id');
Route::post('/categories', [ApiCategoryController::class, 'addCategory']);
Route::patch('/categories/{id}', [ApiCategoryController::class, 'updateCategory'])
    ->whereNumber('id');
Route::delete('/categories/{id}', [ApiCategoryController::class, 'deleteCategory'])
    ->whereNumber('id');




Route::middleware('auth:sanctum')->group(function () {
    Route::get('/newsitems', [ApiNewsitemController::class, 'getNewsitemsByUser']);
    Route::get('/newsitems/{id}', [ApiNewsitemController::class, 'getNewsitemById'])
        ->whereNumber('id');
    Route::post('/newsitems', [ApiNewsitemController::class, 'addNewsitem']);
    Route::patch('/newsitems/{id}', [ApiNewsitemController::class, 'updateNewsitem'])
        ->whereNumber('id');
    Route::delete('/newsitems/{id}', [ApiNewsitemController::class, 'deleteNewsitemy'])
        ->whereNumber('id');
});
