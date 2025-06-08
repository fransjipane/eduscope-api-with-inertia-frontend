<?php

namespace App\Http\Controllers;

use App\Http\Resources\NewsitemResource;
use App\Models\Link;
use App\Models\Newsitem;
use App\Models\Section;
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

        return ['message' => 'The newsitem has been created'];
    }
    public function updateNewsitem(Request $request, $id)
    {
        $newsitem = Newsitem::findOrFail($id);
        Gate::authorize('update', $newsitem);

        $request->validate([
            'title' => 'sometimes|string|max:125|unique:newsitems,title,' . $newsitem->id,
            'category_id' => 'sometimes|exists:categories,id',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'image_alt' => 'string|max:150',
            'sections' => 'sometimes|array',
            'sections.*.order' => 'required_with:sections|integer|min:0',
            'sections.*.text' => 'required_with:sections|string',
            'links' => 'nullable|array',
            'links.*.url' => 'required_with:links|url|max:225',
            'links.*.text' => 'required_with:links|string',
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

        return ['message' => 'The newsitem has been updated'];
    }
    public function deleteNewsitem($id)
    {
        $newsitem = Newsitem::findOrFail($id);

        $newsitem->delete();

        return ['message' => 'The newsitem ' . $newsitem->title . ' has been deleted.'];
    }
    public function updateStatus($id, Request $request)
    {
        $newsitem = Newsitem::findOrFail($id);

        $request->validate([
            'status' => 'required|in:DRAFT,DECLINED,READY',
            'admin_comment' => 'nullable|string|max:255'
        ]);

        $newsitem->update([
            'status' => $request->status,
            'admin_comment' => $request->admin_comment
        ]);

        return ['message' => 'The newsitem ' . $newsitem->title . ' has been updated.'];
    }
}
