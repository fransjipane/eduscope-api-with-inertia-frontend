<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Newsitem;
use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Inertia\Inertia;

class NewsletterController extends Controller
{
    private Collection $categories;

    public function __construct()
    {
        $this->categories = Category::all();
    }

    public function index()
    {
        $categories = $this->categories;
        $subscribers = Subscriber::all()->count();

        return Inertia::render('Newsletter', [
            'categories' => $categories,
            'subscribers' => $subscribers,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'email' => 'required|email:rfc,dns|unique:subscribers,email',
            ],
            [
                'required' => 'E-mail is verplicht en werd niet ingevuld.',
                'email' => 'Het ingevulde e-mailadres is geen geldige e-mail.',
                'unique' => 'Dit e-mailadres is al ingeschreven.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator);
        }
        //
        $token = Str::uuid();
        //        $newsletter = Newsletter::where('status', 'READY')->orderBy('send_at', 'desc')->first();
        //        $featured_newsitem = Cache::remember('featured_news_item', now()->addHours(6), function () {
        //            return NewsItem::inRandomOrder()->first();
        //        });
        //
        //        Mail::to($request->email)->send(new \App\Mail\Newsletter($newsletter->categories, $featured_newsitem, $token));

        Subscriber::create([
            'email' => $request->email,
            'token' => $token,
        ]);

        return to_route('newsletter')->with('success', 'Je inschrijving is bevestigd. Check je mailbox!');
    }

    public function unsubscribe($token)
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        $subscriber->delete();

        return Inertia::render('Unsubscribe', [
            'categories' => $this->categories,
        ]);
    }
}
