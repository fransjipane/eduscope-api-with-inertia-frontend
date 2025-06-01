<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class NewsletterController extends Controller
{
    private $categories;

    public function __construct()
    {
        $this->categories = Category::all();
    }

    public function index()
    {
        $categories = Category::all();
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

        // Otherwise will be redirected to custom ErrorPage with 500
        if ($validator->fails()) {
            return back()
                ->withErrors($validator);
        }

        Subscriber::create($validator->validated());

        return to_route('newsletter')->with('success', 'Je inschrijving is bevestigd. Check je mailbox!');
    }
}
