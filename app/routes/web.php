<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\NewsitemController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewsitemController::class, 'home']);

Route::get('/{id}', [NewsitemController::class, 'article'])
    ->whereNumber('id')->name('home');

Route::get('/rubriek/{id}', [NewsitemController::class, 'articlesByCategory'])
    ->whereNumber('id');

Route::get('/nieuwsbrief', [NewsletterController::class, 'index'])
    ->name('newsletter');

Route::post('/nieuwsbrief', [NewsletterController::class, 'store']);
Route::get('/uitschrijven/{token}', [NewsletterController::class, 'unsubscribe']);

Route::get('/registreer/{token}', [UserController::class, 'index'])->name('register');
Route::post('/registreer/{token}', [UserController::class, 'store']);

// API Authentication
Route::post('/api/login', [ApiAuthController::class, 'login']);
Route::post('/api/logout', [ApiAuthController::class, 'logout']);
