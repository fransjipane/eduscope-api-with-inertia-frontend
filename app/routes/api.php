<?php

use App\Http\Controllers\ApiCategoryController;
use App\Http\Controllers\ApiNewsitemController;
use App\Http\Controllers\ApiUserController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// TODO: Policies (can: ...)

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

Route::get('/writers', [ApiUserController::class, 'getWriters']);
Route::get('/admins', [ApiUserController::class, 'getAdmins']);
Route::patch('/writers/{id}', [ApiUserController::class, 'promoteWriter'])
    ->whereNumber('id');
Route::patch('/admins/{id}', [ApiUserController::class, 'demoteAdmin'])
    ->whereNumber('id');

Route::post('/writers/invite', [ApiUserController::class, 'inviteWriter']);
// TODO Mailer server to send emails
// TODO: POST /writers -> store writer as new user
// TODO: POST /writers/invite -> send invite link to email

// TODO: GET /newsletters
// TODO: PATCH /newsletters
// TODO: GET /newsletters/id
