<?php

use App\Http\Controllers\ApiCategoryController;
use App\Http\Controllers\ApiNewsitemController;
use App\Http\Controllers\ApiNewsletterController;
use App\Http\Controllers\ApiUserController;
use App\Mail\Newsletter;
use App\Models\Category;
use App\Models\Newsitem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // User routes
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Category routes
    Route::get('/categories', [ApiCategoryController::class, 'getCategories']);
    Route::get('/categories/{id}', [ApiCategoryController::class, 'getNewsitemsByCategory'])
        ->whereNumber('id');
    Route::post('/categories', [ApiCategoryController::class, 'addCategory'])
        ->can('admin');
    Route::patch('/categories/{id}', [ApiCategoryController::class, 'updateCategory'])
        ->can('admin')
        ->whereNumber('id');
    Route::delete('/categories/{id}', [ApiCategoryController::class, 'deleteCategory'])
        ->can('admin')
        ->whereNumber('id');

    // Newsitem routes
    Route::get('/newsitems', [ApiNewsitemController::class, 'getNewsitemsByUser']);
    Route::get('/newsitems/{id}', [ApiNewsitemController::class, 'getNewsitemById'])
        ->can('admin')
        ->whereNumber('id');
    Route::post('/newsitems', [ApiNewsitemController::class, 'addNewsitem']);
    Route::post('/newsitems/{id}', [ApiNewsitemController::class, 'updateNewsitem'])
        ->can('admin')
        ->whereNumber('id');
    Route::patch('/newsitems/{id}', [ApiNewsitemController::class, 'updateStatus'])
        ->can('admin')
        ->whereNumber('id');
    Route::delete('/newsitems/{id}', [ApiNewsitemController::class, 'deleteNewsitem'])
        ->can('admin')
        ->whereNumber('id');

    // Newsletter routes
    Route::get('/newsletters', [ApiNewsletterController::class, 'getNewsletters'])
        ->can('admin');
    Route::get('/newsletters/{id}', [ApiNewsletterController::class, 'sendPreview'])
        ->can('admin')
        ->whereNumber('id');
    Route::post('/newsletters', [ApiNewsletterController::class, 'createNewsletter'])
        ->can('admin');
    Route::patch('/newsletters/{id}', [ApiNewsletterController::class, 'updateNewsletter'])
        ->can('admin')
        ->whereNumber('id');

    // User management routes
    Route::get('/writers', [ApiUserController::class, 'getWriters'])
        ->can('admin');
    Route::get('/admins', [ApiUserController::class, 'getAdmins'])
        ->can('admin');
    Route::patch('/writers/{id}', [ApiUserController::class, 'promoteWriter'])
        ->can('admin')
        ->whereNumber('id');
    Route::post('/writers/invite', [ApiUserController::class, 'inviteWriter'])
        ->can('admin');

});

//
// Route::get('/mail/{token}', function ($token) {
//    $categories = \App\Models\Category::all();
//    $featuredNewsItem = Cache::remember('featured_news_item', now()->addHours(6), function () {
//        return \App\Models\Newsitem::inRandomOrder()->first();
//    });
//
//    Mail::to('test@example.com')->send(new Newsletter($categories, $featuredNewsItem, $token));
// //    return new Newsletter($categories, $featuredNewsItem, $token);
// }
// );
//
// Route::get('/mail/render', function () {
//    $categories = \App\Models\Category::all();
//    $featuredNewsItem = Cache::remember('featured_news_item', now()->addHours(6), function () {
//        return \App\Models\Newsitem::inRandomOrder()->first();
//    });
//
//    $token = Hash::make(Str::random(15));
//
//    Mail::to('test@example.com')->send(new Newsletter($categories, $featuredNewsItem, $token));
// //    return new Newsletter($categories, $featuredNewsItem, $token);
// }
// );
