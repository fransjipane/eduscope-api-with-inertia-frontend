<?php

namespace App\Http\Controllers;

use App\Http\Resources\NewsletterResource;
use App\Models\Newsitem;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class ApiNewsletterController extends Controller
{
    public function getNewsletters()
    {
        $newsletters = Newsletter::with('categories')->orderBy('send_at', 'desc')->get();

        return NewsletterResource::collection($newsletters);
    }

    public function sendPreview($id)
    {
        $newsletter = Newsletter::with(['categories.newsitems' => function ($query) {
            $query->where('status', 'READY');
        }])->findOrFail($id);

        $user = Auth::user();

        $featured_newsitem = Cache::remember('featured_news_item', now()->addHours(6), function () {
            return NewsItem::inRandomOrder()->first();
        });

        Mail::to($user->email)->send(new \App\Mail\Newsletter($newsletter->categories, $featured_newsitem, ''));

        return ['message' => 'De nieuwsbrief is verzonden naar '.$user->email.'.'];
    }

    public function createNewsletter(Request $request)
    {

        $request->validate([
            'categories' => 'required|array',
            'categories.*' => 'required|integer|exists:categories,id',
            'send_at' => 'required|date',
        ],
            [
                'categories.required' => 'Categorieën zijn verplicht.',
                'categories.array' => 'Categorieën moeten een lijst zijn.',
                'categories.*.required' => 'Elke categorie is verplicht.',
                'categories.*.integer' => 'Elke categorie moet een nummer zijn.',
                'categories.*.exists' => 'Een opgegeven categorie bestaat niet.',
                'send_at.required' => 'De verzenddatum is verplicht.',
                'send_at.date' => 'De verzenddatum moet een geldige datum zijn.',
            ]);

        $newsletter = Newsletter::create([
            'send_at' => $request->send_at,
            'status' => 'DRAFT',
        ]);

        $newsletter->categories()->sync($request->categories);

        return ['message' => 'De nieuwsbrief is succesvol aangemaakt.'];
    }

    public function updateNewsletter($id, Request $request)
    {
        $newsletter = Newsletter::findOrFail($id);

        $request->validate([
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id',
            'status' => 'nullable|in:DRAFT,DECLINED,READY',
            'send_at' => 'nullable|date',
        ],
            [
                'categories.array' => 'De categorieën moeten een lijst zijn.',
                'categories.*.integer' => 'Elke categorie moet een geldig nummer zijn.',
                'categories.*.exists' => 'Een of meer categorieën bestaan niet.',
                'status.in' => 'De status moet een van de volgende zijn: DRAFT, DECLINED, READY.',
                'send_at.date' => 'De verzenddatum moet een geldige datum zijn.',
            ]);

        if (isset($request->categories)) {
            $newsletter->categories()->sync($request->categories);
        }

        if (isset($request->status)) {
            $newsletter->status = $request->status;
            $newsletter->save();
        }

        if (isset($request->send_at)) {
            $newsletter->send_at = $request->send_at;
            $newsletter->save();
        }

        return ['message' => 'De nieuwsbrief is succesvol aangepast.'];
    }
}
