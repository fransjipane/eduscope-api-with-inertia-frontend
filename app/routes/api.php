<?php

use App\Http\Controllers\ApiCategoryController;
use App\Http\Controllers\ApiNewsitemController;
use App\Http\Controllers\ApiUserController;
use App\Mail\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// TODO: Policies (can: ...)

Route::get('/categories', [ApiCategoryController::class, 'getCategories']);
Route::get('/categories/{id}', [ApiCategoryController::class, 'getNewsitemsByCategory'])
    ->whereNumber('id');
Route::post('/categories', [ApiCategoryController::class, 'addCategory']);
Route::patch('/categories/{id}', [ApiCategoryController::class, 'updateCategory'])
    ->whereNumber('id');
Route::delete('/categories/{id}', [ApiCategoryController::class, 'deleteCategory'])
    ->whereNumber('id');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/newsitems', [ApiNewsitemController::class, 'getNewsitemsByUser']);
    Route::get('/newsitems/{id}', [ApiNewsitemController::class, 'getNewsitemById'])
        ->whereNumber('id');
    Route::post('/newsitems', [ApiNewsitemController::class, 'addNewsitem']);
    Route::patch('/newsitems/{id}', [ApiNewsitemController::class, 'updateNewsitem'])
        ->whereNumber('id');
    Route::delete('/newsitems/{id}', [ApiNewsitemController::class, 'deleteNewsitem'])
        ->whereNumber('id');
});

Route::get('/writers', [ApiUserController::class, 'getWriters']);
Route::get('/admins', [ApiUserController::class, 'getAdmins']);
Route::patch('/writers/{id}', [ApiUserController::class, 'promoteWriter'])
    ->whereNumber('id');

Route::post('/writers/invite', [ApiUserController::class, 'inviteWriter']);
// TODO Mailer server to send emails
// TODO: POST /writers -> store writer as new user
// TODO: POST /writers/invite -> send invite link to email

// TODO: GET /newsletters
// TODO: PATCH /newsletters
// TODO: GET /newsletters/id
// TODO: GET /newsletters/id/preview

Route::get('/mail', function () {
    $categories = \App\Models\Category::all();
    $featuredNewsItem = Cache::remember('featured_news_item', now()->addHours(6), function () {
        return \App\Models\Newsitem::inRandomOrder()->first();
    });

    $token = Hash::make(Str::random(15));

    Mail::to('test@example.com')->send(new Newsletter($categories, $featuredNewsItem, $token));
//    return new Newsletter($categories, $featuredNewsItem, $token);
}
);

Route::get('/mail/render', function () {
    $categories = \App\Models\Category::all();
    $featuredNewsItem = Cache::remember('featured_news_item', now()->addHours(6), function () {
        return \App\Models\Newsitem::inRandomOrder()->first();
    });

    $token = Hash::make(Str::random(15));

//    Mail::to('test@example.com')->send(new Newsletter($categories, $featuredNewsItem, $token));
    return new Newsletter($categories, $featuredNewsItem, $token);
}
);
