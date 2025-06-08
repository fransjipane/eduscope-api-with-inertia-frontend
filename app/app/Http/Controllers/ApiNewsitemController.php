<?php

namespace App\Http\Controllers;

use App\Http\Resources\NewsitemResource;
use App\Models\Link;
use App\Models\Newsitem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ApiNewsitemController extends Controller
{
    public function getNewsitemsByUser()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return NewsitemResource::collection(Newsitem::with(['sections', 'links', 'category'])->get());
        }

        return NewsitemResource::collection(Newsitem::where('writer_id', $user->id)
            ->whereIn('status', ['DRAFT', 'DECLINED'])
            ->with(['sections', 'links', 'category'])
            ->get());
    }

    public function getNewsitemById($id)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $newsitem = Newsitem::with(['sections', 'links', 'writer', 'category'])
                ->findOrFail($id);
        } else {
            $newsitem = Newsitem::with(['sections', 'links', 'writer', 'category'])
                ->where('writer_id', $user->id)
                ->findOrFail($id);
        }

        return new NewsitemResource($newsitem);
    }

    public function addNewsitem(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:125',
            'category_id' => 'required|exists:categories,id',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'image_alt' => 'string|max:150',
            'sections' => 'required|array',
            'sections.*.order' => 'required|integer|min:0',
            'sections.*.text' => 'required|string',
            'links' => 'nullable|array',
            'links.*.url' => 'required|url|max:225',
            'links.*.text' => 'required|string',
        ],
            [
                'title.required' => 'Titel is verplicht.',
                'title.string' => 'Titel moet tekst zijn.',
                'title.max' => 'Titel mag maximaal 125 tekens bevatten.',

                'category_id.required' => 'Categorie is verplicht.',
                'category_id.exists' => 'Geselecteerde categorie bestaat niet.',

                'image_url.image' => 'Bestand moet een afbeelding zijn.',
                'image_url.mimes' => 'Afbeelding moet een van de volgende formaten hebben: jpg, jpeg, png, gif, webp.',
                'image_url.max' => 'Afbeelding mag maximaal 2 MB groot zijn.',

                'image_alt.string' => 'Alternatieve tekst moet een tekst zijn.',
                'image_alt.max' => 'Alternatieve tekst mag maximaal 150 tekens bevatten.',

                'sections.required' => 'Secties zijn verplicht.',
                'sections.array' => 'Secties moeten een array zijn.',

                'sections.*.order.required' => 'Volgorde van elke sectie is verplicht.',
                'sections.*.order.integer' => 'Volgorde moet een geheel getal zijn.',
                'sections.*.order.min' => 'Volgorde moet minimaal 0 zijn.',

                'sections.*.text.required' => 'Tekst van elke sectie is verplicht.',
                'sections.*.text.string' => 'Tekst moet een tekst zijn.',

                'links.array' => 'Links moeten een array zijn.',

                'links.*.url.required' => 'URL van elke link is verplicht.',
                'links.*.url.url' => 'URL moet een geldig webadres zijn.',
                'links.*.url.max' => 'URL mag maximaal 225 tekens bevatten.',

                'links.*.text.required' => 'Tekst van elke link is verplicht.',
                'links.*.text.string' => 'Tekst moet een tekst zijn.',
            ]);

        $user = Auth::user();

        if ($request->hasFile('image_url')) {
            $image = $request->file('image_url');

            $hashedName = $image->hashName();

            $image->storeAs('', $hashedName, 'public');

            $image = $hashedName;
        }

        $newsitem = Newsitem::create([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'writer_id' => $user->id,
            'image_url' => $image ?? null,
            'image_alt' => $request->image_alt,
        ]);

        $newsitem->sections()->createMany($request->sections);
        foreach ($request->links as $link) {
            $link = Link::firstOrCreate(
                ['url' => $link['url']],
                ['text' => $link['text'] ?? null]
            );

            $newsitem->links()->syncWithoutDetaching([$link->id]);
        }

        return ['message' => 'De drat is succesvol aangemaakt.'];
    }

    public function updateNewsitem(Request $request, $id)
    {
        $newsitem = Newsitem::findOrFail($id);
        Gate::authorize('update', $newsitem);

        $request->validate([
            'title' => 'sometimes|string|max:125|unique:newsitems,title,'.$newsitem->id,
            'category_id' => 'sometimes|exists:categories,id',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'image_alt' => 'string|max:150',
            'sections' => 'sometimes|array',
            'sections.*.order' => 'required_with:sections|integer|min:0',
            'sections.*.text' => 'required_with:sections|string',
            'links' => 'nullable|array',
            'links.*.url' => 'required_with:links|url|max:225|distinct',
            'links.*.text' => 'required_with:links|string',
        ],
            [
                'title.string' => 'De titel moet een tekst zijn.',
                'title.max' => 'De titel mag maximaal 125 tekens bevatten.',
                'title.unique' => 'Deze titel is al in gebruik.',

                'category_id.exists' => 'De opgegeven categorie bestaat niet.',

                'image_url.image' => 'Het bestand moet een afbeelding zijn.',
                'image_url.mimes' => 'De afbeelding moet van het type jpg, jpeg, png, gif of webp zijn.',
                'image_url.max' => 'De afbeelding mag maximaal 2 MB groot zijn.',

                'image_alt.string' => 'De alternatieve tekst moet een tekst zijn.',
                'image_alt.max' => 'De alternatieve tekst mag maximaal 150 tekens bevatten.',

                'sections.array' => 'Secties moeten een array zijn.',
                'sections.*.order.required_with' => 'De volgorde is verplicht wanneer er secties zijn.',
                'sections.*.order.integer' => 'De volgorde moet een geheel getal zijn.',
                'sections.*.order.min' => 'De volgorde moet minimaal 0 zijn.',
                'sections.*.text.required_with' => 'Tekst is verplicht wanneer er secties zijn.',
                'sections.*.text.string' => 'De tekst moet een tekst zijn.',

                'links.array' => 'Links moeten een array zijn.',
                'links.*.url.required_with' => 'De URL is verplicht wanneer er links zijn.',
                'links.*.url.distinct' => 'Je mag niet dezelfde URL meerdere keren toevoegen.',
                'links.*.url.url' => 'De URL moet een geldig webadres zijn.',
                'links.*.url.max' => 'De URL mag maximaal 225 tekens bevatten.',
                'links.*.text.required_with' => 'De tekst is verplicht wanneer er links zijn.',
                'links.*.text.string' => 'De tekst moet een tekst zijn.',
            ]);

        if ($request->hasFile('image_url')) {
            $image = $request->file('image_url');

            $hashedName = $image->hashName();

            $image->storeAs('', $hashedName, 'public');

            $image = $hashedName;
        }

        $updateData = [];

        if ($request->has('title')) {
            $updateData['title'] = $request->title;
        }

        if ($request->has('category_id')) {
            $updateData['category_id'] = $request->category_id;
        }

        if (isset($image)) {
            $updateData['image_url'] = $image;
        }

        if ($request->has('image_alt')) {
            $updateData['image_alt'] = $request->image_alt;
        }

        $newsitem->update($updateData);

        if ($request->filled('sections')) {
            $newsitem->sections()->delete();
            $newsitem->sections()->createMany($request->sections);
        }

        if ($request->filled('links')) {
            $newsitem->links()->detach();

            foreach ($request->links as $link) {
                $link = Link::updateOrCreate(
                    ['url' => $link['url']],
                    ['text' => $link['text']]
                );

                $newsitem->links()->attach($link->id);
            }
        }

        return ['message' => 'Het nieuwsitem is succesvol aangepast'];
    }

    public function deleteNewsitem($id)
    {
        $newsitem = Newsitem::findOrFail($id);

        $newsitem->delete();

        return ['message' => 'Het nieuwsitem is succesvol verwijderd.'];
    }

    public function updateStatus($id, Request $request)
    {
        $newsitem = Newsitem::findOrFail($id);

        $request->validate([
            'status' => 'required|in:DRAFT,DECLINED,READY',
            'admin_comment' => 'nullable|string|max:255',
        ],
            [
                'status.required' => 'De status is verplicht.',
                'status.in' => 'De opgegeven status is ongeldig. Kies uit: DRAFT, DECLINED of READY.',
                'admin_comment.string' => 'De opmerking moet een tekst zijn.',
                'admin_comment.max' => 'De opmerking mag niet langer zijn dan 255 tekens.',
            ]
        );

        $newsitem->update([
            'status' => $request->status,
            'admin_comment' => $request->admin_comment,
        ]);

        return ['message' => 'De status is succesvol aangepast.'];
    }
}
