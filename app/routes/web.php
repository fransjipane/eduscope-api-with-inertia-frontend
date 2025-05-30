<?php

use App\Http\Controllers\ApiAuthController;
use App\Models\Category;
use App\Models\Newsitem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $categories = Category::all();
    $newsitems = Newsitem::with('sections')->orderBy('updated_at', 'desc')->get();

    return Inertia::render('Home', [
        'categories' => $categories,
        'newsitems' => $newsitems
    ]);
});

Route::get('/{id}', function ($id) {
    $categories = Category::all();
    $newsitem = Newsitem::with(['sections', 'writer'])->findOrFail($id);

    return Inertia::render('Article', [
        'categories' => $categories,
        'newsitem' => $newsitem,
    ]);
})->whereNumber('id');

Route::get('/rubriek/{id}', function () {
    $categories = Category::all();

    return Inertia::render('Home', ['categories' => $categories]);
})->whereNumber('id');


// API Authentication
Route::post('/api/login', [ApiAuthController::class, 'login']);
Route::post('/api/logout', [ApiAuthController::class, 'logout']);
