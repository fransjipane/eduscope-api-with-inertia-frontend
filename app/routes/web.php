<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\NewsitemController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Newsitem;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

Route::get('/',  [NewsitemController::class, 'home']);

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

// TODO: /uitschrijven/{token}
