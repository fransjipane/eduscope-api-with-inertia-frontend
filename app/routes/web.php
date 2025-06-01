<?php

use App\Http\Controllers\ApiAuthController;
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

Route::get('/', function () {
    $categories = Category::all();
    $newsitems = Newsitem::with('sections')->orderBy('updated_at', 'desc')->get();

    $featuredNewsItem = Cache::remember('featured_news_item', now()->addHours(6), function () {
        return NewsItem::inRandomOrder()->first();
    });

    return Inertia::render('Home', [
        'categories' => $categories,
        'newsitems' => $newsitems,
        'featured_newsitem' => $featuredNewsItem
    ]);
});

Route::get('/{id}', function ($id) {
    $categories = Category::all();
    $newsitem = Newsitem::with(['sections', 'writer', 'links'])->findOrFail($id);
    $otherNewsitems = Newsitem::with(['sections'])
        /* ->where('category_id', $newsitem->category_id) */
        ->where('id', '!=', $newsitem->id)
        ->latest()
        ->take(3)
        ->get();

    return Inertia::render('Article', [
        'categories' => $categories,
        'newsitem' => $newsitem,
        'other_newsitems' => $otherNewsitems,
    ]);
})->whereNumber('id')->name('home');

Route::get('/nieuwsbrief', function () {
    $categories = Category::all();
    $subscribers = Subscriber::all()->count();

    return Inertia::render('Newsletter', [
        'categories' => $categories,
        'subscribers' => $subscribers
    ]);
})->name('newsletter');

Route::post('/nieuwsbrief', function (Request $request) {
    $validator = Validator::make(
        $request->all(),
        [
            'email' => 'required|email|unique:subscribers,email',
        ],
        [
            'required' => 'E-mail is verplicht en werd niet ingevuld.',
            'email' =>  'Het ingevulde e-mailadres is geen geldige e-mail.',
            'unqiue' => 'Dit e-mailadres is al ingeschreven.'
        ]
    );

    Subscriber::create($validator->validated());

    return to_route('newsletter')->with('success', 'Je inschrijving is bevestigd. Check je mailbox!');
});

Route::get('/rubriek/{id}', function ($id) {
    $categories = Category::all();
    $category = Category::findOrFail($id);
    $newsitems = Newsitem::with('sections')->where('category_id', '=', $id)->orderBy('updated_at', 'desc')->get();
    $featuredNewsItem = Cache::get('featured_news_item');

    return Inertia::render('Home', [
        'categories' => $categories,
        'newsitems' => $newsitems,
        'featured_newsitem' => $featuredNewsItem,
        'category' => $category
    ]);
})->whereNumber('id');


// API Authentication
Route::post('/api/login', [ApiAuthController::class, 'login']);
Route::post('/api/logout', [ApiAuthController::class, 'logout']);
