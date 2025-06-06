<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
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
            'subscribers' => $subscribers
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
                'email' =>  'Het ingevulde e-mailadres is geen geldige e-mail.',
                'unique' => 'Dit e-mailadres is al ingeschreven.'
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator);
        }

        $token = Str::uuid();

        // TODO: Send newsletter upon subscribing

        Subscriber::create([
            'email' => $request->email,
            'token' => $token
        ]);

        return to_route('newsletter')->with('success', 'Je inschrijving is bevestigd. Check je mailbox!');
    }

    public function unsubscribe($token){
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        $subscriber->delete();

        return Inertia::render('Unsubscribe', [
            'categories' => $this->categories,
        ]);
    }
}
