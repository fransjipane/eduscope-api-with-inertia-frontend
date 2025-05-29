<?php

use App\Http\Controllers\ApiAuthController;
use App\Models\Newsitem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});


// API Authentication
Route::post('/api/login', [ApiAuthController::class, 'login']);
Route::post('/api/logout', [ApiAuthController::class, 'logout']);
