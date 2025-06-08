<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Newsitem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class NewsitemController extends Controller
{
    private Collection $categories;

    public function __construct()
    {
        $this->categories = Category::all();
    }

    public function home()
    {
        $newsitems = Newsitem::with('sections')
            ->where('status', 'READY')
            ->orderBy('updated_at', 'desc')->get();

        $featuredNewsItem = Cache::remember('featured_news_item', now()->addHours(6), function () {
            return NewsItem::inRandomOrder()->first();
        });

        return Inertia::render('Home', [
            'categories' => $this->categories,
            'newsitems' => $newsitems,
            'featured_newsitem' => $featuredNewsItem,
        ]);
    }

    public function article($id)
    {
        $categories = Category::all();
        $newsitem = Newsitem::with(['sections', 'writer', 'links'])->findOrFail($id);
        $otherNewsitems = Newsitem::with(['sections'])
            /* ->where('category_id', $newsitem->category_id) */
            ->where('id', '!=', $newsitem->id)
            ->where('status', 'READY')
            ->latest()
            ->take(3)
            ->get();

        return Inertia::render('Article', [
            'categories' => $this->categories,
            'newsitem' => $newsitem,
            'other_newsitems' => $otherNewsitems,
        ]);
    }

    public function articlesByCategory($id)
    {
        $categories = Category::all();
        $category = Category::findOrFail($id);
        $newsitems = Newsitem::with('sections')
            ->where('status', 'READY')
            ->where('category_id', '=', $id)->orderBy('updated_at', 'desc')->get();
        $featuredNewsItem = Cache::get('featured_news_item');

        return Inertia::render('Home', [
            'categories' => $this->categories,
            'newsitems' => $newsitems,
            'featured_newsitem' => $featuredNewsItem,
            'category' => $category
        ]);
    }
}
