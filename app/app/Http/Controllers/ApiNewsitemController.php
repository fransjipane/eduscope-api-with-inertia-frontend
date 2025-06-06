<?php

namespace App\Http\Controllers;

use App\Http\Resources\NewsitemResource;
use App\Models\Link;
use App\Models\Newsitem;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiNewsitemController extends Controller
{
    public function getNewsitemsByUser()
    {
        $user = Auth::user();
        return NewsitemResource::collection(Newsitem::where('writer_id', $user->id)
            ->whereIn('status', ['DRAFT', 'DECLINED'])
            ->with('sections', 'links')
            ->get());
    }
    public function getNewsitemById($id)
    {
        $user = Auth::user();

        $newsitem = Newsitem::with(['sections', 'links', 'writer'])
            ->where('writer_id', $user->id)
            ->findOrFail($id);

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
        $newsitem->links()->createMany($request->links);

        return ['message' => 'The newsitem has been created'];
    }
    public function updateNewsitem(Request $request, $id)
    {
        $newsitem = Newsitem::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|string|max:125|unique:newsitems,title,' . $newsitem->id,
            'category_id' => 'sometimes|exists:categories,id',
            'image_url' => 'nullable|url|max:255',
            'image_alt' => 'string|max:150',
            'sections' => 'sometimes|array',
            'sections.*.order' => 'required_with:sections|integer|min:0',
            'sections.*.text' => 'required_with:sections|string',
            'links' => 'nullable|array',
            'links.*.url' => 'required_with:links|url|max:225',
            'links.*.text' => 'required_with:links|string',
        ]);

        $newsitem->update($request->only([
            'title',
            'category_id',
            'image_url',
            'image_alt',
        ]));

        if ($request->filled('sections')) {
            $newsitem->sections()->delete();
            $newsitem->sections()->createMany($request->sections);
        }

        if ($request->filled('links')) {
            $newsitem->links()->detach();

            foreach ($request->links as $linkData) {
                $link = Link::firstOrCreate([
                    'url' => $linkData['url']
                ], [
                    'text' => $linkData['text']
                ]);

                $newsitem->links()->attach($link->id);
            }
        }

        return ['message' => 'The newsitem has been updated'];
    }
    public function deleteNewsitem($id)
    {
        $newsitem = Newsitem::findOrFail($id);

        $newsitem->delete();

        return ['message' => 'The newsitem ' . $newsitem->title . ' has been deleted.'];
    }
}
